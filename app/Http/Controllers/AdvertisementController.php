<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|max:5120',
            'text' => 'required|string|max:500',
        ]);

        $path = $request->file('image')->store('advertisements', 'public');

        $advertisement = Advertisement::create([
            'image_path' => $path,
            'text' => $validated['text'],
        ]);

        $imageUrl = Storage::disk('public')->url($path);
        $baseUrl = rtrim(config('app.url'), '/');

        return response()->json([
            'id' => $advertisement->id,
            'image_url' => $imageUrl,
            'files' => [
                'index.html' => $this->buildIndexHtml($advertisement, $imageUrl),
                'scripts.js' => $this->buildScriptsJs($advertisement, $baseUrl),
            ],
        ], 201);
    }

    public function trackImpression(Advertisement $advertisement)
    {
        $advertisement->increment('impressions_count');

        return response()->noContent();
    }

    public function trackClick(Advertisement $advertisement)
    {
        $advertisement->increment('clicks_count');

        return response()->noContent();
    }

    public function dashboard()
    {
        $advertisements = Advertisement::latest()->get();

        return view('dashboard', ['advertisements' => $advertisements]);
    }

    private function buildIndexHtml(Advertisement $advertisement, string $imageUrl): string
    {
        $text = e($advertisement->text);
        $adId = $advertisement->id;

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
.ad-container {
    display: inline-block;
    max-width: 300px;
    font-family: Arial, sans-serif;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    text-align: center;
}
.ad-container img {
    width: 100%;
    display: block;
    cursor: pointer;
}
.ad-container p {
    padding: 8px 12px;
    margin: 0;
    font-size: 14px;
    color: #333;
}
</style>
</head>
<body>
<div class="ad-container" data-ad-id="{$adId}">
    <img src="{$imageUrl}" alt="advertisement">
    <p>{$text}</p>
</div>
<script src="scripts.js"></script>
</body>
</html>
HTML;
    }

    private function buildScriptsJs(Advertisement $advertisement, string $baseUrl): string
    {
        $adId = $advertisement->id;

        return <<<JS
(function () {
    var adId = {$adId};
    var apiBase = "{$baseUrl}/api";
    var container = document.querySelector('[data-ad-id="' + adId + '"]');

    if (!container) {
        return;
    }

    function sendEvent(endpoint) {
        var url = apiBase + "/advertisements/" + adId + "/" + endpoint;
        if (navigator.sendBeacon) {
            navigator.sendBeacon(url);
        } else {
            fetch(url, { method: "POST", keepalive: true });
        }
    }

    sendEvent("impression");

    var image = container.querySelector("img");
    if (image) {
        image.addEventListener("click", function () {
            sendEvent("click");
        });
    }
})();
JS;
    }
}