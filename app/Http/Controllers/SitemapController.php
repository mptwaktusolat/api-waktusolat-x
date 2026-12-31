<?php

namespace App\Http\Controllers;

use App\Announcements\Announcement;
use App\Announcements\AnnouncementRepository;

class SitemapController extends Controller
{
    public function __construct(private readonly AnnouncementRepository $announcements) {}

    public function __invoke()
    {
        $pages = collect(['home', 'scribe', 'announcements', 'data-health', 'feedback', 'submit-your-app'])
            ->map(fn (string $name) => ['loc' => route($name), 'lastmod' => null]);

        $posts = $this->announcements->all()
            ->map(fn (Announcement $announcement) => [
                'loc' => route('announcement', $announcement->slug),
                'lastmod' => $announcement->date->toDateString(),
            ]);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', ['urls' => $pages->concat($posts)])->render();

        return response($xml)->header('Content-Type', 'application/xml');
    }
}
