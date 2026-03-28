<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    public function generateTitles($category)
    {
        $prompt = "Generate 15 YouTube course titles for '$category'. Return ONLY a JSON array of strings. Example: ['Title 1', 'Title 2']";

        $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY');

        $response = Http::post($url, [
            'contents' => [['parts' => [['text' => $prompt]]]]
        ]);

        $data = $response->json();
        Log::info(json_encode($data));
        $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '[]';

        $cleanJson = preg_replace('/```json|```/', '', $rawText);

        return json_decode($cleanJson, true) ?? [];
    }
}
