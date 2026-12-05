<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\FasilitasHalaman;
use App\Models\Foto;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap for search engines.
     */
    public function index(): Response
    {
        $urls = [];

        $staticRoutes = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => url('/profil/sambutan'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/profil/tentang'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/profil/visimisi'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => url('/profil/struktur-organisasi'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/profil/pegawai'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/layanan/pemanfaatan-fasilitas'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => url('/layanan/identifikasi-kebutuhan-diklat'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/layanan/sertifikat-elektronik'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/layanan/survei-kepuasan-diklat'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => url('/agenda'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => url('/informasi'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => url('/galeri/foto'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/galeri/video'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => url('/kontak'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        foreach ($staticRoutes as $route) {
            $urls[] = $route;
        }

        FasilitasHalaman::where('status', 1)
            ->orderBy('urutan')
            ->get(['slug', 'updated_at'])
            ->each(function ($halaman) use (&$urls) {
                $urls[] = [
                    'loc' => url('/layanan/pemanfaatan-fasilitas/' . $halaman->slug),
                    'lastmod' => $halaman->updated_at?->timezone('Asia/Makassar')->toAtomString(),
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                ];
            });

        Post::where('status', 2)
            ->latest('updated_at')
            ->get(['id_post', 'slug', 'updated_at', 'created_at'])
            ->each(function ($post) use (&$urls) {
                $lastmod = ($post->updated_at ?? $post->created_at)?->timezone('Asia/Makassar')->toAtomString();
                $urls[] = [
                    'loc' => url('/informasi/' . ($post->slug ?: $post->id_post)),
                    'lastmod' => $lastmod,
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                ];
            });

        Agenda::where('status', 1)
            ->latest('updated_at')
            ->get(['id_agenda', 'slug', 'updated_at', 'created_at'])
            ->each(function ($agenda) use (&$urls) {
                $lastmod = ($agenda->updated_at ?? $agenda->created_at)?->timezone('Asia/Makassar')->toAtomString();
                $urls[] = [
                    'loc' => url('/agenda/' . ($agenda->slug ?: $agenda->id_agenda)),
                    'lastmod' => $lastmod,
                    'priority' => '0.7',
                    'changefreq' => 'weekly',
                ];
            });

        Foto::where('status', 2)
            ->latest('updated_at')
            ->get(['id_foto', 'slug', 'updated_at', 'created_at'])
            ->each(function ($foto) use (&$urls) {
                $lastmod = ($foto->updated_at ?? $foto->created_at)?->timezone('Asia/Makassar')->toAtomString();
                $urls[] = [
                    'loc' => url('/galeri/foto/' . ($foto->slug ?: $foto->id_foto)),
                    'lastmod' => $lastmod,
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                ];
            });

        Video::where('status', 2)
            ->latest('updated_at')
            ->get(['id_video', 'slug', 'updated_at', 'created_at'])
            ->each(function ($video) use (&$urls) {
                $lastmod = ($video->updated_at ?? $video->created_at)?->timezone('Asia/Makassar')->toAtomString();
                $urls[] = [
                    'loc' => url('/galeri/video/' . ($video->slug ?: $video->id_video)),
                    'lastmod' => $lastmod,
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                ];
            });

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            if (!empty($item['lastmod'])) {
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1, 'UTF-8');
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            }
            $xml .= "    <changefreq>{$item['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$item['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
