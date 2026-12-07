<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Facility;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function sendMessage(Request $request)
    {
        $userMessage = trim((string) $request->input('message'));

        if ($userMessage === '') {
            return response()->json(['reply' => 'Silakan masukkan pertanyaan atau ceritamu dulu ya 🐾']);
        }

        $apiKey = trim((string) env('GEMINI_API_KEY'));
        if ($apiKey === '') {
            return response()->json(['reply' => 'API Key belum dipasang di .env']);
        }

        // Ambil konteks fasilitas Balikpapan dari database jika relevan
        $facilitiesContext = '';
        $lowerMsg = mb_strtolower($userMessage);

        if (
            str_contains($lowerMsg, 'rekomendasi') ||
            str_contains($lowerMsg, 'klinik') ||
            str_contains($lowerMsg, 'petshop') ||
            str_contains($lowerMsg, 'grooming') ||
            str_contains($lowerMsg, 'terdekat') ||
            str_contains($lowerMsg, 'tempat') ||
            str_contains($lowerMsg, 'balikpapan') ||
            str_contains($lowerMsg, 'dokter')
        ) {
            try {
                $facilities = Facility::with('category')->get();
                if ($facilities->count() > 0) {
                    $facilitiesContext = "\n\nBerikut data fasilitas pet care resmi di PawFinder Balikpapan:\n";
                    foreach ($facilities as $f) {
                        $cat = $f->category ? $f->category->name : 'Fasilitas';
                        $facilitiesContext .= "- {$f->name} ({$cat}), Alamat: {$f->address}, Telp: {$f->phone}\n";
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika tabel belum tersedia
            }
        }

        $systemPrompt = 'Kamu adalah Paw Assistant, asisten AI yang ramah, hangat, dan interaktif khusus perawatan hewan peliharaan serta rekomendasi tempat di Balikpapan. '
            . 'Jawab semua obrolan pengguna dengan luwes dan nyambung—baik obrolan santai soal hewan peliharaan, kesehatan, perawatan, maupun rekomendasi fasilitas di Balikpapan.'
            . $facilitiesContext;

        $models = [
            'gemini-3.8-flash',
            'gemini-3.5-flash-lite',
            'gemini-3.7-flash',
        ];

        $lastError = '';

        foreach ($models as $index => $model) {
            if ($index > 0) {
                usleep(350000);
            }

            try {
                $response = Http::withoutVerifying()
                    ->connectTimeout(8)
                    ->timeout(15)
                    ->withOptions([
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    ])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $systemPrompt . "\n\nPertanyaan: " . $userMessage]
                                ]
                            ]
                        ]
                    ]);

                if ($response->successful()) {
                    $reply = $response->json('candidates.0.content.parts.0.text');
                    if (!empty($reply)) {
                        return response()->json(['reply' => trim($reply)]);
                    }
                }

                $lastError = $response->json('error.message') ?? ('HTTP ' . $response->status());
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
            }
        }

        return response()->json([
            'reply' => 'Semua server Gemini sedang sibuk sementara (' . $lastError . '). Coba klik kirim ulang beberapa detik lagi ya!'
        ]);
    }
}