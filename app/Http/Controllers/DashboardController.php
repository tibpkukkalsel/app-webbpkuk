<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Kontak;
use App\Models\FasilitasPemesan;
use App\Models\ProdukUmkm;
use App\Models\Pegawai;
use App\Models\Agenda;
use App\Models\User;

class DashboardController extends Controller
{
    public function view()
    {
        $user = auth()->user();
        $isSuperadmin = $user?->hasRole('Superadmin') ?? false;

        $postScope = fn () => Post::when(!$isSuperadmin, fn ($q) => $q->where('id_user', $user?->id));

        $totalBerita = $postScope()->where('jenis', 'Berita')->count();
        $totalArtikel = $postScope()->where('jenis', 'Artikel')->count();
        $totalInfo = $postScope()->whereIn('jenis', ['Info', 'Tips', 'Info dan Tips'])->count();
        $totalSemuaPost = $postScope()->count();
        $postPublish = $postScope()->where('status', 2)->count();
        $postDraft = $postScope()->where('status', 0)->count();

        $totalKontak = Kontak::count();
        $kontakMenunggu = Kontak::where('status', 'belum')->count();

        $totalPemesanFasilitas = FasilitasPemesan::count();
        $pemesanMenunggu = FasilitasPemesan::where('status', 'Menunggu Konfirmasi')->count();

        $totalProdukUmkm = ProdukUmkm::count();
        $totalPegawai = Pegawai::count();
        $totalAgenda = Agenda::count();
        $totalUser = User::count();

        $latestPosts = $postScope()
            ->with('kategori')
            ->latest('created_at')
            ->take(5)
            ->get();

        $latestKontak = Kontak::latest('created_at')
            ->take(5)
            ->get();

        $latestPemesan = FasilitasPemesan::latest('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard.view', compact(
            'totalBerita',
            'totalArtikel',
            'totalInfo',
            'totalSemuaPost',
            'postPublish',
            'postDraft',
            'totalKontak',
            'kontakMenunggu',
            'totalPemesanFasilitas',
            'pemesanMenunggu',
            'totalProdukUmkm',
            'totalPegawai',
            'totalAgenda',
            'totalUser',
            'latestPosts',
            'latestKontak',
            'latestPemesan'
        ));
    }
}
