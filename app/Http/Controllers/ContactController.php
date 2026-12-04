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

        Mail::to(config('company.email'))->send(new ContactFormMail([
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
