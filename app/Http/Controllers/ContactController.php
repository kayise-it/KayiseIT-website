<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;
use App\Mail\SubscribeMail;
use App\Models\Subscription;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Anhskohbo\NoCaptcha\Facades\NoCaptcha;
use Illuminate\Support\Facades\Http;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Services\ClientLeadService;
use App\Services\ServicesService;

class ContactController extends Controller
{

    protected $servicesService;

    public function __construct(ServicesService $servicesService)
    {
        $this->servicesService = $servicesService;
    }

    public function index()
    {
        // Retrieve all services using the service layer
        $services = $this->servicesService->getAllServices();

        // Return services as JSON response for the contact page
        return view('contact', compact('services'));
    }

    // If you're using an API route to fetch services
    public function getServices()
    {
        // Fetch all services from the database
        $services = Service::all();

        // Return the services as JSON
        return response()->json($services);
    }
    

    public function contact(Request $request)
    {
        if ($request->input('intent') === 'package') {
            return $this->storePackageRequest($request);
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:4000',
            'services' => 'nullable|array|max:12',
            'services.*' => 'string|max:32',
            'g-recaptcha-response' => [
                'required',
                function (string $attribute, mixed $value, $fail) use ($request) {
                    $g_response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => config('services.recaptcha.secret_key'),
                        'response' => $value,
                        'remoteip' => $request->ip(),
                    ]);
                    if (! $g_response->json('success')) {
                        $fail('The form could not be verified. Please try again.');
                    }
                },
            ],
        ], [
            'g-recaptcha-response.required' => 'The form could not be verified. Please try again.',
        ]);

        $wanted = array_values(array_unique(array_map(
            'strval',
            $validatedData['services'] ?? []
        )));
        $found = $wanted === []
            ? collect()
            : Service::query()->whereIn('service_id', $wanted)->pluck('name', 'service_id');
        $serviceNames = [];
        foreach ($wanted as $serviceId) {
            if (isset($found[$serviceId])) {
                $serviceNames[] = $found[$serviceId];
            }
        }

        $storedMessage = $validatedData['message'];
        if ($serviceNames !== []) {
            $storedMessage = 'Services: '.implode(', ', $serviceNames)."\n\n".$storedMessage;
        }

        $message = new Message;
        $message->name = $validatedData['name'];
        $message->email = $validatedData['email'];
        $message->subject = $validatedData['subject'];
        $message->message = $storedMessage;
        $message->save();

        app(ClientLeadService::class)->captureInquiry([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'subject' => $validatedData['subject'],
            'message' => $storedMessage,
        ]);

        Mail::to((string) config('company.email'))->send(new ContactFormMail([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'subject' => $validatedData['subject'],
            'message' => $storedMessage,
        ]));

        $notice = 'Your message has been sent. We will reply during office hours.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $notice]);
        }

        return redirect()->back()->with('success', $notice);
    }

    /**
     * One-step package request from a service page. Same lead capture as the contact form.
     * Email is optional when a phone number is given. The contact form does not send intent=package.
     */
    protected function storePackageRequest(Request $request)
    {
        if (filled($request->input('company_website'))) {
            return response()->json(['message' => "Thanks. We'll get back to you today."]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'services' => 'required|array|size:1',
            'services.0' => 'required|string|max:32',
            'package' => 'nullable|string|max:191',
            'tier' => 'nullable|string|in:small,medium,enterprise',
        ], [
            'name.required' => 'Please tell us your name.',
            'email.email' => 'That email does not look right.',
            'services.required' => 'We could not tell which offer this is for. Please try again.',
        ]);

        $email = trim((string) ($validated['email'] ?? ''));
        $phone = trim((string) ($validated['phone'] ?? ''));
        if ($email === '' && $phone === '') {
            return response()->json([
                'message' => 'Add an email or a phone number so we can reach you.',
                'errors' => [
                    'phone' => ['Add an email or a phone number so we can reach you.'],
                ],
            ], 422);
        }

        $serviceId = (string) $validated['services'][0];
        $service = Service::query()->where('service_id', $serviceId)->first();
        if (! $service) {
            return response()->json([
                'message' => 'That offer is not available.',
                'errors' => ['services' => ['That offer is not available.']],
            ], 422);
        }

        $packageName = trim((string) ($validated['package'] ?? ''));
        if ($packageName !== '') {
            $ownsPackage = ServicePackage::query()
                ->where('name', $packageName)
                ->whereHas('tier', function ($query) use ($service) {
                    $query->where('service_id', $service->id);
                })
                ->exists();
            if (! $ownsPackage) {
                return response()->json([
                    'message' => 'That package is not available.',
                    'errors' => ['package' => ['That package is not available.']],
                ], 422);
            }
        }

        $subject = mb_substr(
            $packageName !== '' ? $service->name.': '.$packageName : $service->name.' — quote request',
            0,
            191
        );
        $tier = $validated['tier'] ?? '';
        $lines = [
            $packageName !== '' ? 'Package request: '.$packageName : 'Quote request',
            'Service: '.$service->name.' ('.$service->service_id.')',
        ];
        if ($tier !== '') {
            $lines[] = 'Page: '.$tier;
        }
        if ($phone !== '') {
            $lines[] = 'Phone: '.$phone;
        }
        $storedMessage = implode("\n", $lines);

        if ($email !== '') {
            $message = new Message;
            $message->name = $validated['name'];
            $message->email = $email;
            $message->subject = $subject;
            $message->message = $storedMessage;
            $message->save();
        }

        app(ClientLeadService::class)->captureInquiry([
            'name' => $validated['name'],
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'subject' => $subject,
            'message' => $storedMessage,
            'lead_source' => 'website',
        ]);

        $mailData = [
            'name' => $validated['name'],
            'email' => $email !== '' ? $email : 'Phone only: '.$phone,
            'subject' => $subject,
            'message' => $storedMessage,
        ];

        try {
            if ($email !== '') {
                Mail::to((string) config('company.email'))->send(new ContactFormMail($mailData));
            } else {
                Mail::send('emails.contact', ['data' => $mailData], function ($mail) use ($subject) {
                    $mail->to((string) config('company.email'))->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json(['message' => "Thanks. We'll get back to you today."]);
    }

    public function subscribe(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Check if the email already exists in the subscriptions table
            $existingSubscription = Subscription::where('email', $user->email)->first();
            if ($existingSubscription) {
                return redirect()->back()->with('error', 'You have already subscribed!');
            }

            $subscription = new Subscription;
            $subscription->name = $user->name;
            $subscription->email = $user->email;
            $subscription->save();

            // Send the email
            Mail::to(config('company.email'))->send(new SubscribeMail($subscription));
        } else {

            // Validate the email field
            $request->validate([
                'email' => 'required|email|unique:subscriptions,email',
            ], [
                'email.unique' => 'This email is already subscribed.',
            ]);

            $subscription = new Subscription;
            $subscription->email = $request->email;
            $subscription->save();

            // Send the email
            Mail::to(config('company.email'))->send(new SubscribeMail($subscription));
        }

        // Redirect back with success message
        return redirect()->back()->with('success', 'Thanks for subscribing!');
    }
}
