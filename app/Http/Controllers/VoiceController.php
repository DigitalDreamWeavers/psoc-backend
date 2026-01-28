<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VoiceController extends Controller
{
    public function makeCall(Request $request)
    {
        $request->validate([
            'to' => 'required',
        ]);

        $sid = env('TWILIO_ACCOUNT_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $from = env('TWILIO_PHONE_NUMBER');
        
        // Use the TwiML URL. Note: For production, this should be a public URL.
        // For local dev, we can use a raw TwiML parameter.
        $twiml = '<Response><Say voice="alice">This is a system drill alert. All monitoring stations are now in test mode. Please acknowledge the drill on your dashboard.</Say></Response>';

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Calls.json";

        try {
            $response = Http::withBasicAuth($sid, $token)
                ->asForm()
                ->post($url, [
                    'To' => $request->to,
                    'From' => $from,
                    'Twiml' => $twiml,
                ]);

            Log::info('Twilio Call Response', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Call initiated successfully',
                    'call_sid' => $response->json()['sid'] ?? null
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate call',
                'error' => $response->json()
            ], 400);

        } catch (\Exception $e) {
            Log::error('Twilio Call Exception', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while initiating call',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
