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
        $userMessage = trim($request->input('message'));

        if (empty($userMessage)) {
            return response()->json(['reply' => 'Silakan masukkan pertanyaan kamu.']);
        }

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json(['reply' => 'API Key belum dipasang di .env']);
        }

        // Ambil konteks fasilitas Balikpapan dari database
        $facilitiesContext = "";
        $lowerMsg = strtolower($userMessage);
        
        if (str_contains($lowerMsg, 'rekomendasi') || str_contains($lowerMsg, 'klinik') || str_contains($lowerMsg, 'petshop') || str_contains($lowerMsg, 'grooming') || str_contains($lowerMsg, 'terdekat') || str_contains($lowerMsg, 'tempat')) {
            $facilities = Facility::with('category')->get();
            if ($facilities->count() > 0) {
                $facilitiesContext = "\n\nBerikut data fasilitas pet care resmi di PawFinder Balikpapan:\n";
                foreach ($facilities as $f) {
                    $cat = $f->category ? $f->category->name : 'Fasilitas';
                    $facilitiesContext .= "- {$f->name} ({$cat}), Alamat: {$f->address}, Telp: {$f->phone}\n";
                }
            }
        }

        $systemPrompt = "Kamu adalah Paw Assistant, asisten AI ramah khusus perawatan hewan peliharaan dan rekomendasi tempat di Balikpapan. Jawab dengan ringkas, ramah, dan membantu." . $facilitiesContext;

        // Daftar model Gemini asli (jika satu high demand, otomatis pindah ke model berikutnya)
        $models = [
            'gemini-3.8-flash-lite',
            'gemini-3.8-flash',
            'gemini-3.5-flash',
            'gemini-3.8-pro',
        ];

        $lastError = '';

        foreach ($models as $model) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(20)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => trim($apiKey),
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
                        return response()->json(['reply' => $reply]);
                    }
                }

                $lastError = $response->json('error.message') ?? 'HTTP ' . $response->status();

            } catch (\Exception $e) {
                $lastError = $e->getMessage();
            }
        }

        return response()->json(['reply' => 'Semua server Gemini sedang sibuk sementara (' . $lastError . '). Coba klik kirim ulang beberapa detik lagi ya!']);
    }
}