<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class cachecontroller extends Controller
{
    public function cachedImage()
    {
        $imagePath = public_path('images/cat.png');

        if (!is_dir(public_path('images'))) {
            mkdir(public_path('images'), 0755, true);
        }

        $content = file_get_contents($imagePath);
        $etag = md5($content);

        return response($content, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=86400') // 24 години
            ->header('Expires', gmdate('D, d M Y H:i:s \G\M\T', time() + 86400))
            ->header('ETag', $etag);
    }

    public function cachedCss()
    {
        $cssContent = "
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 20px;
                background-color: #f0f0f0;
            }
            .cached-element {
                color: #2c3e50;
                padding: 15px;
                border: 2px solid #3498db;
                border-radius: 5px;
                background-color: white;
            }
        ";

        $etag = md5($cssContent);

        return response($cssContent, 200)
            ->header('Content-Type', 'text/css')
            ->header('Cache-Control', 'public, max-age=86400') // 24 години
            ->header('Expires', gmdate('D, d M Y H:i:s \G\M\T', time() + 86400))
            ->header('ETag', $etag);
    }
}
