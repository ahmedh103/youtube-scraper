<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeService
{
    public function searchPlaylists($query)
    {
        $apiKey = env('YOUTUBE_API_KEY');
        Log::info("query youtube: " .$query);

        $searchResponse = Http::get('https://www.googleapis.com/youtube/v3/search', [
            'part' => 'snippet',
            'q' => $query,
            'type' => 'playlist',
            'maxResults' => 2,
            'key' => $apiKey,
        ]);

        if ($searchResponse->failed()) {
            Log::error("YouTube Search API Failed: " . $searchResponse->body());
            return [];
        }

        $items = $searchResponse->json()['items'] ?? [];
        if (empty($items)) return [];

        $ids = collect($items)->pluck('id.playlistId')->implode(',');

        $detailsResponse = Http::get('https://www.googleapis.com/youtube/v3/playlists', [
            'part' => 'snippet,contentDetails',
            'id' => $ids,
            'key' => $apiKey,
        ]);

        return $detailsResponse->json()['items'] ?? $items;
    }
}
