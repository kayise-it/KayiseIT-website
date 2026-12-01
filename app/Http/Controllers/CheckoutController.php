<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Models\SubService;
use App\Models\Items;
use App\Models\Quotation;
use Illuminate\Http\Request;
use App\Services\KitAccounting\InvoiceGateway;
use App\Services\KitAccounting\KitAccountingException;

class CheckoutController extends Controller
{
    public function checkout()
    {
        return view('checkout/checkout');
    }

    public function check(Request $request, $subservice_id)
    {
        $subservice = Subservice::findOrFail($subservice_id);
        $selectedOptions = $request->input('options', []);

        $subtotal = $subservice->price;

        foreach ($selectedOptions as $option) {
            $subtotal += $option['price'];
        }

        $vat = $subtotal * 0.15;

        $total = $subtotal + $vat;

        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://api.exchangerate-api.com/v4/latest/USD');
        $exchangeData = json_decode($response->getBody(), true);
        $exchangeRate = $exchangeData['rates']['ZAR'];

        $totalUSD = $total / $exchangeRate;

        return view('checkout/checkout', compact('subservice', 'selectedOptions', 'totalUSD', 'subtotal'));
    }

    /**
     * Legacy checkout path — create invoice in Kit, not Website MySQL SoT.
     */
    public function quote(Request $request, InvoiceGateway $invoiceGateway)
    {
        $selectedOptions = [];
        $subservice = Subservice::find($request->input('subservice_id'));
        if (! $subservice) {
            return back()->with('error', 'Subservice not found.');
        }

        $lineItems = [[
            'item' => $subservice->name,
            'qty' => 1,
            'price' => $subservice->price,
            'tax_rate' => 15,
        ]];

        if (! is_null($request->options)) {
            foreach ($request->options as $option) {
                if (! empty($option['id']) && ! empty($option['qty'])) {
                    $selectedOptions[] = $option;
                    $lineItems[] = [
                        'item' => $option['name'] ?? 'Option',
                        'qty' => $option['qty'],
                        'price' => $option['price'] ?? 0,
                        'tax_rate' => 15,
                    ];
                }
            }
        }

        try {
            $invoice = $invoiceGateway->createForUser(auth()->user(), $lineItems, [
                'invoice_status' => 'sent',
            ]);
        } catch (KitAccountingException $e) {
            return back()->with('error', 'Could not create invoice in Kit Accounting.');
        }

        $userEmail = auth()->user()->email;
        $data = [
            'invoice' => $invoice,
            'total_price' => $invoice->total_price,
            'vat_total' => $invoice->vat,
            'items' => collect($lineItems),
        ];

        Mail::send('emails.invoice', $data, function ($message) use ($userEmail, $invoice) {
            $message->to($userEmail)
                ->subject('Invoice - '.$invoice->invoice_no);
        });

        $request->session()->put('selectedOptions', $selectedOptions);

        return back()->with('success', 'Invoice created in Kit Accounting.');
    }

    public function save_invoice(Request $request, $id, InvoiceGateway $invoiceGateway)
    {
        $quotation = Quotation::findOrFail($id);
        $lines = Items::where('QI_id', $quotation->quotation_no)->get();
        if ($lines->isEmpty()) {
            return response()->json(['message' => 'Quotation has no line items'], 422);
        }

        $user = \App\Models\User::findOrFail($quotation->user_id);
        $payloadLines = $lines->map(fn ($row) => [
            'item' => $row->item ?? $row->name ?? 'Item',
            'qty' => $row->qty ?? 1,
            'price' => $row->price ?? 0,
            'tax_rate' => 15,
        ])->all();

        try {
            $invoice = $invoiceGateway->createForUser($user, $payloadLines, [
                'invoice_status' => 'sent',
            ]);
        } catch (KitAccountingException $e) {
            return response()->json(['message' => 'Could not store invoice in Kit Accounting'], 502);
        }

        return response()->json([
            'message' => 'Invoice stored successfully',
            'invoice_id' => $invoice->id,
            'kit_invoice_id' => $invoice->kit_invoice_id,
        ], 201);
    }
}
