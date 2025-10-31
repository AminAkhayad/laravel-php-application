<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Post;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            [
                'loc'        => url('/'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority'   => '1.0',
            ],
            [
                'loc'        => url('/games'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority'   => '0.9',
            ],
            [
                'loc'        => url('/posts'),
                'lastmod'    => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority'   => '0.7',
            ],
        ];

        foreach (Game::select('id','updated_at')->orderByDesc('updated_at')->get() as $g) {
            $urls[] = [
                'loc'        => url("/games/{$g->id}"),
                'lastmod'    => optional($g->updated_at)->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.8',
            ];
        }

        foreach (Post::select('id','updated_at')->orderByDesc('updated_at')->get() as $p) {
            $urls[] = [
                'loc'        => url("/posts/{$p->id}"),
                'lastmod'    => optional($p->updated_at)->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority'   => '0.6',
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
