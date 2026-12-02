<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OcrController extends Controller
{
    public function extractNik(Request $request)
    {
        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $apiKey = config('ticketwar.anthropic_api_key');
        if (!$apiKey) {
            return response()->json(['nik' => null], 503);
        }

        try {
            $file      = $request->file('image');
            $imageData = base64_encode(file_get_contents($file->getRealPath()));
            $mediaType = $file->getMimeType() ?: 'image/jpeg';

            $response = Http::withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->timeout(15)->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 64,
                'messages'   => [[
                    'role'    => 'user',
                    'content' => [
                        [
                            'type'   => 'image',
                            'source' => [
                                'type'       => 'base64',
                                'media_type' => $mediaType,
                                'data'       => $imageData,
                            ],
                        ],
                        [
                            'type' => 'text',
                            'text' => 'This is an Indonesian KTP (Kartu Tanda Penduduk). Extract ONLY the NIK number (16-digit number after the "NIK" label). Reply with ONLY the 16 digits, nothing else. If not found, reply NOT_FOUND.',
                        ],
                    ],
                ]],
            ]);

            if (!$response->successful()) {
                return response()->json(['nik' => null], 500);
            }

            $text = trim($response->json('content.0.text') ?? '');
            $nik  = preg_replace('/\D/', '', $text);

            if (strlen($nik) === 16) {
                return response()->json(['nik' => $nik]);
            }

            return response()->json(['nik' => null]);
        } catch (\Throwable) {
            return response()->json(['nik' => null], 500);
        }
    }
}
