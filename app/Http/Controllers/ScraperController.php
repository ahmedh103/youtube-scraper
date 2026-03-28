<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playlist;
use App\Jobs\ProcessScraper;
use Illuminate\Support\Facades\DB;

class ScraperController extends Controller
{
    public function index(Request $request)
    {
        $isProcessing = DB::table('jobs')->exists();

        $categoriesStats = Playlist::selectRaw('TRIM(category) as category_name, count(*) as total')
            ->groupBy('category_name')
            ->get();

        $query = Playlist::latest();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereRaw('TRIM(category) = ?', [trim($request->category)]);
        }

        $playlists = $query->paginate(12)->withQueryString();

        return view('index', compact('playlists', 'categoriesStats', 'isProcessing'));
    }

    public function fetch(Request $request)
    {
        $request->validate(['categories' => 'required|string']);
        
        $categories = array_filter(array_map('trim', explode("\n", $request->categories)));

        ProcessScraper::dispatch($categories);

        return redirect('/')->with('status', 'جاري العمل في الخلفية...');
    }
}