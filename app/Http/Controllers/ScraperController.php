<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;
use App\Services\YouTubeService;
use App\Models\Playlist;

class ScraperController extends Controller
{
    protected $ai;
    protected $youtube;

    public function __construct(AIService $ai, YouTubeService $youtube)
    {
        $this->ai = $ai;
        $this->youtube = $youtube;
    }

    public function index()
    {
        $playlists = Playlist::latest()->get();
        return view('index', compact('playlists'));
    }

    public function fetch(Request $request)
    {
        $categories = explode("\n", $request->categories);

        foreach ($categories as $category) {
            $titles = $this->ai->generateTitles(trim($category));
        
            foreach ($titles as $title) {
                $results = $this->youtube->searchPlaylists($title);

                foreach ($results as $item) {
                    Playlist::updateOrCreate(
                        ['playlist_id' => $item['id']['playlistId']],
                        [
                            'title' => $item['snippet']['title'],
                            'description' => $item['snippet']['description'],
                            'thumbnail' => $item['snippet']['thumbnails']['medium']['url'] ?? '',
                            'channel_name' => $item['snippet']['channelTitle'],
                            'category' => $category,
                        ]
                    );
                }
            }
        }

        return redirect('/');
    }
}
