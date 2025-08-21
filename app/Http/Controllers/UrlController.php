<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // Show the form (homepage)
    public function index()
    {
        $urls = ShortUrl::latest()->get();
        return view('welcome', compact('urls'));
    }

    // Store the short URL
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        // Generate random 6 character code
        $shortCode = Str::random(6);

        // Save to database
        $shortUrl = ShortUrl::create([
            'original_url' => $request->original_url,
            'short_code'   => $shortCode
        ]);

        return back()->with('short_url', url($shortCode));
    }

    // Redirect to the original URL
    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();
        $shortUrl->increment('clicks'); // Count visits
        return redirect()->away($shortUrl->original_url);
    }

    // ✅ Delete a short URL
    public function destroy($id)
    {
        $url = ShortUrl::findOrFail($id);
        $url->delete();

        return redirect()->route('home')->with('success', 'URL deleted successfully!');
    }
}
