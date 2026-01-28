<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsController extends Controller
{
    public function sendOne(Request $request)
    {
        $request->validate([
            'contact_number' => 'required',
            'message' => 'required',
        ]);

        $url = env('BARANGAY_TXTBOX_URL');
        $apiKey = env('BARANGAY_TXTBOX_API_KEY');

        Log::info('Attempting to send SMS', [
            'url' => $url,
            'number' => $request->contact_number,
        ]);

        try {
            $response = Http::withHeaders([
                'X-TXTBOX-Auth' => $apiKey,
            ])->post($url, [
                'number' => $request->contact_number,
                'message' => $request->message,
            ]);

            Log::info('Txtbox API Response', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'SMS sent successfully',
                    'data' => $response->json()
                ]);
            }

            Log::error('SMS Sending Failed', ['response' => $response->body()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to send SMS',
                'error' => $response->json()
            ], 400);

        } catch (\Exception $e) {
            Log::error('SMS Exception', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while sending SMS',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getBalance()
    {
        // Txtbox balance API could be added here if needed to support the frontend UI
        return response()->json([
            'sms_credits' => 100.00 // Placeholder for now
        ]);
    }
}
