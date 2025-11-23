<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;

class MpesaController extends Controller
{
    private $consumerKey;
    private $consumerSecret;
    private $shortcode;
    private $passkey;

    public function __construct()
    {
        $this->consumerKey    = env('MPESA_CONSUMER_KEY');
        $this->consumerSecret = env('MPESA_CONSUMER_SECRET');
        $this->shortcode      = env('MPESA_SHORTCODE');
        $this->passkey        = env('MPESA_PASSKEY');
    }

    /**
     * Generate OAuth Token
     */
    private function getAccessToken()
    {
        $url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";

        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)->get($url);

        return $response['access_token'] ?? null;
    }

    /**
     * Initiate STK Push
     */
    public function initiateStkPush(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        $phone = $this->formatPhone($request->phone);
        $amount = intval(round($request->amount));

        // Save pending payment
        $payment = Payment::create([
            'phone' => $phone,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        $timestamp = date('YmdHis');
        $password  = base64_encode($this->shortcode . $this->passkey . $timestamp);
        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            return response()->json(['error' => 'Unable to generate access token'], 500);
        }

        $stkUrl = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

        $payload = [
            "BusinessShortCode" => $this->shortcode,
            "Password"          => $password,
            "Timestamp"         => $timestamp,
            "TransactionType"   => "CustomerPayBillOnline",
            "Amount"            => $amount,
            "PartyA"            => $phone,
            "PartyB"            => $this->shortcode,
            "PhoneNumber"       => $phone,
            "CallBackURL"       => route('mpesa.callback'),
            "AccountReference"  => "Livestock Payment",
            "TransactionDesc"   => "Payment for livestock"
        ];

        $response = Http::withToken($accessToken)->post($stkUrl, $payload);

        Log::info("STK Push Response:", $response->json());

        // Save transaction id if available
        if (isset($response['CheckoutRequestID'])) {
            $payment->transaction_id = $response['CheckoutRequestID'];
            $payment->save();
        }

        return redirect()->back()->with('success', 'STK Push initiated. Check your phone to complete payment.');

    }


    /**
     * Callback Handler
     */
    public function callback(Request $request)
    {
        Log::info("M-Pesa Callback Response: ", $request->all());

        $callbackData = $request->all();
        $checkoutRequestID = $callbackData['Body']['stkCallback']['CheckoutRequestID'] ?? null;
        $resultCode = $callbackData['Body']['stkCallback']['ResultCode'] ?? 1;

        $payment = Payment::where('transaction_id', $checkoutRequestID)->first();

        if ($payment) {
            $payment->callback_response = json_encode($callbackData);
            $payment->status = ($resultCode === 0) ? 'success' : 'failed';
            $payment->save();
        } else {
            // save unmatched callbacks for auditing
            Payment::create([
                'transaction_id' => $checkoutRequestID,
                'callback_response' => json_encode($callbackData),
                'status' => ($resultCode === 0) ? 'success' : 'failed',
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Convert numbers like 07**, 2547**, +2547**
     */
    private function formatPhone($phone)
    {
        $phone = trim($phone);

        if (substr($phone, 0, 1) == '+') {
            $phone = substr($phone, 1);
        }

        if (substr($phone, 0, 1) == '0') {
            $phone = '254' . substr($phone, 1);
        }

        if (substr($phone, 0, 3) != '254') {
            $phone = '254' . $phone;
        }

        return $phone;
    }
}
