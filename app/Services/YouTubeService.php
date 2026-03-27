<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class YouTubeService
{
    public function searchPlaylists($query)
    {
        $response = Http::get('https://www.googleapis.com/youtube/v3/search', [
            'part' => 'snippet',
            'q' => $query,
            'type' => 'playlist',
            'maxResults' => 2,
            'key' => env('YOUTUBE_API_KEY'),
        ]);

        return $response['items'] ?? [];
    }
}