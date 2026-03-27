<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    public function generateTitles($category)
    {
        $url = 'https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key=' . env('GEMINI_API_KEY');

        $response = Http::post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => "Generate a plain list of 15 short, catchy YouTube course titles about $category. One title per line. No numbers, no bolding, no extra text."]
                    ]
                ]
            ]
        ]);

        $data = $response->json();

        if (!isset($data['candidates'][0]['content']['parts'])) {
            return [];
        }

        // Combine all parts into one string (sometimes the AI splits the response)
        $text = '';
        foreach ($data['candidates'][0]['content']['parts'] as $part) {
            $text .= $part['text'] ?? '';
        }

        // 1. Split by new lines
        // 2. Remove Markdown characters like "*" or "-"
        // 3. Trim whitespace
        // 4. Remove empty lines
        $titles = explode("\n", $text);

        $cleanTitles = array_map(function ($title) {
            return trim(str_replace(['*', '-', '#'], '', $title));
        }, $titles);

        return array_filter($cleanTitles, 'strlen');
    }
}
