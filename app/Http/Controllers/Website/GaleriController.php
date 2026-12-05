<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Models\Hashtag;
use App\Models\Identitas;
use App\Models\Kategori;
use App\Models\Tentang;
use App\Models\Video;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function view(Request $request)
    {
        $search = $request->query('q');
        $selectedKategori = $request->query('kategori');

        $query = Foto::with(['kategori', 'items'])
            ->withCount('items')
            ->where('status', 2);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhereHas('items', function ($itemQuery) use ($search) {
                        $itemQuery->where('keterangan', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($selectedKategori)) {
            $query->where('id_kategori', $selectedKategori);
        }

        $galeriFoto = $query->latest('created_at')->paginate(9)->withQueryString();

        $kategoriList = Kategori::orderBy('kategori')->get();
        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.galeri.view', compact(
            'galeriFoto',
            'kategoriList',
            'selectedKategori',
            'search',
            'tentang',
            'identitas'
        ));
    }

    public function viewVideo(Request $request)
    {
        $search = $request->query('q');
        $selectedKategori = $request->query('kategori');

        $query = Video::with('kategori')
            ->where('status', 2);

        if (!empty($search)) {
            $query->where('judul', 'like', "%{$search}%");
        }

        if (!empty($selectedKategori)) {
            $query->where('id_kategori', $selectedKategori);
        }

        $galeriVideo = $query->latest('created_at')->paginate(9)->withQueryString();

        $kategoriList = Kategori::orderBy('kategori')->get();
        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.galeri.video', compact(
            'galeriVideo',
            'kategoriList',
            'selectedKategori',
            'search',
            'tentang',
            'identitas'
        ));
    }

    public function detail(Request $request, $slug)
    {
        $foto = Foto::with(['kategori', 'user', 'items'])
            ->where('status', 2)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhere('id_foto', $slug);
            })
            ->firstOrFail();

        // Increment count view per hour per device
        $ip = $request->ip();
        $userAgent = md5($request->userAgent() ?? '');
        $currentHour = date('YmdH');
        $viewKey = 'viewed_galeri_foto_' . $foto->id_foto . '_' . md5($ip . '_' . $userAgent) . '_' . $currentHour;

        if (!$request->session()->has($viewKey) && !cache()->has($viewKey)) {
            $foto->increment('view_count');
            $request->session()->put($viewKey, true);
            cache()->put($viewKey, true, now()->addHour());
        }

        // 5 Galeri Foto Lainnya
        $latestFotos = Foto::with(['kategori', 'items'])
            ->withCount('items')
            ->where('status', 2)
            ->where('id_foto', '!=', $foto->id_foto)
            ->latest('created_at')
            ->take(5)
            ->get();

        // Tag Populer (widget sidebar)
        $popularHashtags = Hashtag::whereHas('posts', function ($query) {
            $query->where('status', 2);
        })
            ->withCount(['posts' => function ($query) {
                $query->where('status', 2);
            }])
            ->orderByDesc('posts_count')
            ->take(6)
            ->get();

        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.galeri.detail', compact(
            'foto',
            'latestFotos',
            'popularHashtags',
            'tentang',
            'identitas'
        ));
    }

    public function detailVideo(Request $request, $slug)
    {
        $video = Video::with(['kategori', 'user'])
            ->where('status', 2)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhere('id_video', $slug);
            })
            ->firstOrFail();

        // Increment count view per hour per device
        $ip = $request->ip();
        $userAgent = md5($request->userAgent() ?? '');
        $currentHour = date('YmdH');
        $viewKey = 'viewed_video_' . $video->id_video . '_' . md5($ip . '_' . $userAgent) . '_' . $currentHour;

        if (!$request->session()->has($viewKey) && !cache()->has($viewKey)) {
            $video->increment('view_count');
            $request->session()->put($viewKey, true);
            cache()->put($viewKey, true, now()->addHour());
        }

        // 5 Video Lainnya / Terbaru
        $latestVideos = Video::with('kategori')
            ->where('status', 2)
            ->where('id_video', '!=', $video->id_video)
            ->latest('created_at')
            ->take(5)
            ->get();

        $kategoriList = Kategori::orderBy('kategori')->get();
        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.galeri.detail-video', compact(
            'video',
            'latestVideos',
            'kategoriList',
            'tentang',
            'identitas'
        ));
    }
}
