<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\AIService;
use App\Services\YouTubeService;
use App\Models\Playlist;
use Illuminate\Support\Facades\Log;

class ProcessScraper implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $categories;

    public function __construct($categories)
    {
        $this->categories = $categories;
    }

    public function handle(AIService $ai, YouTubeService $youtube)
    {
        foreach ($this->categories as $category) {
            $category = trim($category);
            if (empty($category)) continue;

            Log::info("Starting collection for category: " . $category);

            $titles = $ai->generateTitles($category);

            if (!is_array($titles) || empty($titles)) {
                Log::warning("No titles generated for: " . $category);
                continue;
            }

            foreach ($titles as $title) {
                Log::info("Searching YouTube for title: " . $title);
                
                $results = $youtube->searchPlaylists($title);

                foreach ($results as $item) {

                    $playlist = Playlist::updateOrCreate(
                        ['playlist_id' => $item['id']['playlistId']],
                        [
                            'title' => $item['snippet']['title'],
                            'description' => $item['snippet']['description'] ?? '',
                            'thumbnail' => $item['snippet']['thumbnails']['medium']['url'] ?? '',
                            'channel_name' => $item['snippet']['channelTitle'],
                            'category' => $category, 
                        ]
                    );
                    
                    if ($playlist->wasRecentlyCreated) {
                        Log::info("New Playlist Saved: " . $playlist->title);
                    }
                }
            }
        }
    }
}