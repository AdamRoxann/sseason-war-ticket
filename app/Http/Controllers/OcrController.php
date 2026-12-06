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

        $file = $request->file('image');

        $nik = $this->extractWithClaude($file);

        if (!$nik) {
            $nik = $this->extractWithTesseract($file);
        }

        return $nik
            ? response()->json(['nik' => $nik])
            : response()->json(['nik' => null]);
    }

    private function extractWithClaude($file): ?string
    {
        $apiKey = config('ticketwar.anthropic_api_key');
        if (!$apiKey) return null;

        try {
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
                            'source' => ['type' => 'base64', 'media_type' => $mediaType, 'data' => $imageData],
                        ],
                        [
                            'type' => 'text',
                            'text' => 'This is an Indonesian KTP (Kartu Tanda Penduduk). Extract ONLY the NIK number (16-digit number after the "NIK" label). Reply with ONLY the 16 digits, nothing else. If not found, reply NOT_FOUND.',
                        ],
                    ],
                ]],
            ]);

            if (!$response->successful()) return null;

            $text = trim($response->json('content.0.text') ?? '');
            $nik  = preg_replace('/\D/', '', $text);

            return strlen($nik) === 16 ? $nik : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function extractWithTesseract($file): ?string
    {
        $tesseract = trim(shell_exec('which tesseract') ?? '');
        if (!$tesseract) return null;

        $tmpIn  = tempnam(sys_get_temp_dir(), 'ktp_') . '.' . $file->getClientOriginalExtension();
        $tmpOut = tempnam(sys_get_temp_dir(), 'ktp_ocr');

        try {
            copy($file->getRealPath(), $tmpIn);

            $cmd = escapeshellcmd($tesseract)
                . ' ' . escapeshellarg($tmpIn)
                . ' ' . escapeshellarg($tmpOut)
                . ' -l ind+eng --oem 1 --psm 6 2>/dev/null';
            exec($cmd);

            $text = file_get_contents($tmpOut . '.txt') ?: '';

            // Try strict: standalone 16-digit block
            if (preg_match('/\b(\d{16})\b/', $text, $m)) {
                return $m[1];
            }

            // Looser: NIK label followed by digits (handles spaces/noise between)
            if (preg_match('/NIK[^\d]*(\d[\d\s]{14,17}\d)/i', $text, $m)) {
                $nik = preg_replace('/\D/', '', $m[1]);
                if (strlen($nik) === 16) return $nik;
            }

            return null;
        } finally {
            @unlink($tmpIn);
            @unlink($tmpOut);
            @unlink($tmpOut . '.txt');
        }
    }
}
