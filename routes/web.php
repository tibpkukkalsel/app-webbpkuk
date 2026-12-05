<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\FasilitasFotoController;
use App\Http\Controllers\FasilitasTarifController;
use App\Http\Controllers\FasilitasHalamanController;
use App\Http\Controllers\FasilitasPemesanController;
use App\Http\Controllers\FasilitasRiwayatController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\HalamanutamaController;
use App\Http\Controllers\HashtagController;
use App\Http\Controllers\IdentitasController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProdukUmkmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorganisasiController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\VisimisiController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\InfografisController;
use App\Http\Controllers\SeksiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SambutanController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Website\BerandaController as WebsiteBerandaController;
use App\Http\Controllers\Website\SambutanController as WebsiteSambutanController;
use App\Http\Controllers\Website\TentangController as WebsiteTentangController;
use App\Http\Controllers\Website\VisimisiController as WebsiteVisimisiController;
use App\Http\Controllers\Website\StorganisasiController as WebsiteStorganisasiController;
use App\Http\Controllers\Website\InformasiController as WebsiteInformasiController;
use App\Http\Controllers\Website\GaleriController as WebsiteGaleriController;
use App\Http\Controllers\Website\AgendaController as WebsiteAgendaController;
use App\Http\Controllers\Website\PegawaiController as WebsitePegawaiController;
use App\Http\Controllers\Website\FasilitasController as WebsiteFasilitasController;
use App\Http\Controllers\Website\KontakController as WebsiteKontakController;
use App\Http\Controllers\Website\SitemapController as WebsiteSitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteBerandaController::class, 'view']);
Route::get('/sitemap.xml', [WebsiteSitemapController::class, 'index'])->name('website.sitemap');
// Nonaktifkan halaman laporan pengembangan
// Route::get('/laporan-pengembangan', function () {
//     $reportPath = storage_path('app/laporan_pengembangan.md');
//     if (!file_exists($reportPath)) {
//         $reportPath = 'C:\\Users\\sahru\\.gemini\\antigravity-ide\\brain\\90fa84ef-bf79-4844-9caf-933649965d73\\Laporan_Pengembangan_Database_dan_Aplikasi_Balatkop.md';
//     }
//     $content = file_exists($reportPath) ? file_get_contents($reportPath) : '';
//     return view('laporan-pengembangan', compact('content'));
// });
// Nonaktifkan halaman laporan relasi tabel
// Route::get('/laporan-relasi-tabel', function () {
//     return view('laporan-relasi-tabel');
// })->name('laporan.relasi-tabel');
// Route::get('/relasi-tabel', function () {
//     return redirect()->route('laporan.relasi-tabel');
// });
Route::get('/profil/sambutan', [WebsiteSambutanController::class, 'view'])->name('website.profil.sambutan');
Route::get('/profil/tentang', [WebsiteTentangController::class, 'view'])->name('website.profil.tentang');
Route::get('/profil/visimisi', [WebsiteVisimisiController::class, 'view'])->name('website.profil.visimisi');
Route::get('/profil/struktur-organisasi', [WebsiteStorganisasiController::class, 'view'])->name('website.profil.storganisasi');
Route::get('/profil/pegawai', [WebsitePegawaiController::class, 'view'])->name('website.profil.pegawai');
Route::get('/layanan/identifikasi-kebutuhan-diklat', function () {
    $identitas = \App\Models\Identitas::all();
    $tentang   = \App\Models\Tentang::all();
    return view('pengembangan.view', compact('identitas', 'tentang'));
})->name('website.layanan.identifikasi');
Route::get('/layanan/sertifikat-elektronik', function () {
    $identitas = \App\Models\Identitas::all();
    $tentang   = \App\Models\Tentang::all();
    return view('pengembangan.view', compact('identitas', 'tentang'));
})->name('website.layanan.sertifikat');
Route::get('/layanan/survei-kepuasan-diklat', function () {
    $identitas = \App\Models\Identitas::all();
    $tentang   = \App\Models\Tentang::all();
    return view('pengembangan.view', compact('identitas', 'tentang'));
})->name('website.layanan.survei');
Route::get('/layanan/pemanfaatan-fasilitas', [WebsiteFasilitasController::class, 'view'])->name('website.layanan.fasilitas');
Route::get('/layanan/pemanfaatan-fasilitas/pesan-online', [WebsiteFasilitasController::class, 'pesan'])
    ->middleware('throttle:15,1')
    ->name('website.layanan.fasilitas.pesan');
Route::get('/layanan/pemanfaatan-fasilitas/cek-status', [WebsiteFasilitasController::class, 'cekStatus'])
    ->middleware('throttle:20,1')
    ->name('website.layanan.fasilitas.cekStatus');
Route::get('/layanan/pemanfaatan-fasilitas/{slug}', [WebsiteFasilitasController::class, 'halaman'])->name('website.layanan.fasilitas.halaman');

// AI Chatbot Aira Endpoint (DISABLED)
// Route::post('/ai-chat/respond', [\App\Http\Controllers\Website\AiChatController::class, 'respond'])->name('website.ai-chat.respond');
Route::get('/agenda', [WebsiteAgendaController::class, 'view'])
    ->middleware('throttle:30,1')
    ->name('website.agenda');
Route::get('/agenda/{slug}', [WebsiteAgendaController::class, 'detail'])->name('website.agenda.detail');
Route::get('/informasi', [WebsiteInformasiController::class, 'view'])
    ->middleware('throttle:30,1')
    ->name('website.informasi');
Route::get('/informasi/draft/{slug}', [WebsiteInformasiController::class, 'previewDraft'])
    ->name('website.informasi.draft');
Route::get('/informasi/{slug}', [WebsiteInformasiController::class, 'detail'])->name('website.informasi.detail');
Route::get('/galeri', function() { return redirect('/galeri/foto'); })->name('website.galeri');
Route::get('/galeri/foto', [WebsiteGaleriController::class, 'view'])->name('website.galeri.foto');
Route::get('/galeri/video', [WebsiteGaleriController::class, 'viewVideo'])->name('website.galeri.video');
Route::get('/galeri/video/{slug}', [WebsiteGaleriController::class, 'detailVideo'])->name('website.galeri.video.detail');
Route::get('/galeri/foto/{slug}', [WebsiteGaleriController::class, 'detail'])->name('website.galeri.detail');
Route::get('/galeri/{slug}', [WebsiteGaleriController::class, 'detail']);
Route::get('/gallery/{slug}', [WebsiteGaleriController::class, 'detail']);
Route::get('/kontak', [WebsiteKontakController::class, 'view'])->name('website.kontak');
Route::post('/kontak/kirim', [WebsiteKontakController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('website.kontak.kirim');

// Route::post('/ai-chat/respond', [\App\Http\Controllers\Website\AiChatController::class, 'respond'])
//     ->middleware('throttle:30,1')
//     ->name('website.ai-chat.respond');





Route::prefix('cp-x14')
    ->middleware('auth')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'view'])
            ->name('dashboard');
        //Start Crud PENGGUNA
        Route::get('/pengguna', [UsersController::class, 'view'])
            ->middleware('permission:pengguna.view')
            ->name('pengguna.view');
        Route::post('/pengguna/simpan', [UsersController::class, 'store'])
            ->middleware('permission:pengguna.store')
            ->name('pengguna.store');
        Route::post('/pengguna/edit', [UsersController::class, 'edit'])
            ->middleware('permission:pengguna.edit')
            ->name('pengguna.edit');
        Route::post('/pengguna/update', [UsersController::class, 'update'])
            ->middleware('permission:pengguna.update')
            ->name('pengguna.update');
        Route::post('/pengguna/hapus', [UsersController::class, 'delete'])
            ->middleware('permission:pengguna.delete')
            ->name('pengguna.delete');
        Route::get('/log-pengguna', function () {
            return view('admin.log-pengguna.index');
        })->middleware('role:Superadmin')->name('log-pengguna.view');
        Route::get('/audit-aktivitas', function () {
            return view('admin.audit-aktivitas.index');
        })->middleware('role:Superadmin')->name('audit-aktivitas.view');
        //end crud PENGGUNA
        //Start Crud KATEGORI
        Route::get('/kategori', [KategoriController::class, 'view'])
            ->middleware('permission:pengguna.view')
            ->name('kategori.view');
        //end crud KATEGORI
        //Start Crud SEKSI
        Route::get('/seksi', [SeksiController::class, 'view'])
            ->middleware('permission:pengguna.view')
            ->name('seksi.view');
        //end crud SEKSI
        //Start Crud JABATAN
        Route::get('/jabatan', [JabatanController::class, 'view'])
            ->middleware('permission:pengguna.view')
            ->name('jabatan.view');
        //end crud JABATAN
        //Start Crud PEGAWAI
        Route::get('/pegawai', [PegawaiController::class, 'view'])
            ->middleware('permission:pengguna.view')
            ->name('pegawai.view');
        //end crud PEGAWAI
        //Start Crud IDENTITAS
        Route::get('/identitas', [IdentitasController::class, 'view'])
            ->middleware('permission:identitas.view')
            ->name('identitas.view');
        //end crud IDENTITAS
        //Start Crud FOOTER
        Route::get('/footer', [FooterController::class, 'view'])
            ->middleware('permission:footer.view')
            ->name('footer.view');
        //end crud FOOTER
        //Start Crud Beranda
        Route::get('/beranda/bannerutama', [BerandaController::class, 'bannerutama_view'])
            ->middleware('permission:beranda.view')
            ->name('bannerutama.view');
         Route::get('/beranda/mitra', [BerandaController::class, 'mitra_view'])
            ->middleware('permission:beranda.view')
            ->name('mitra.view');
        Route::get('/beranda/tajuktentang', [BerandaController::class, 'tajuktentang_view'])
            ->middleware('permission:beranda.view')
            ->name('tajuktentang.view');  
        Route::get('/beranda/tajukcard', [BerandaController::class, 'tajukcard_view'])
            ->middleware('permission:beranda.view')
            ->name('tajukcard.view');
        Route::get('/beranda/kalimattajuk', [BerandaController::class, 'kalimattajuk_view'])
            ->middleware('permission:beranda.view')
            ->name('kalimattajuk.view');    
        //Start Crud HERO BANNER
        Route::get('/hero-banner', [HeroBannerController::class, 'view'])
            ->middleware('permission:beranda.view')
            ->name('hero-banner.view');
        //end crud HERO BANNER

        //Start Crud INFOGRAFIS
        Route::get('/infografis', [InfografisController::class, 'view'])
            ->middleware('permission:beranda.view')
            ->name('infografis.view');
        //end crud INFOGRAFIS
        //end crud BERANDA
        //Start Crud PROFILE WEBSITE
        Route::get('/profile/sambutan', [SambutanController::class, 'view'])
            ->middleware('permission:profile.konfig')
            ->name('sambutan.view');
        Route::get('/profile/tentang', [TentangController::class, 'view'])
            ->middleware('permission:profile.konfig')
            ->name('tentang.view');
        Route::get('/profile/visimisi', [VisimisiController::class, 'view'])
            ->middleware('permission:profile.konfig')
            ->name('visimisi.view');
        Route::get('/profile/strukturorganisasi', [StorganisasiController::class, 'view'])
            ->middleware('permission:profile.konfig')
            ->name('storganisasi.view');
        Route::get('/fasilitas', [FasilitasController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.view');
        Route::get('/fasilitas/{id_fasilitas}/foto', [FasilitasFotoController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.foto.view');
        Route::get('/fasilitas/{id_fasilitas}/tarif', [FasilitasTarifController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.tarif.view');
        Route::get('/fasilitas/halaman', [FasilitasHalamanController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.halaman.view');
        Route::get('/fasilitas/halaman/create', [FasilitasHalamanController::class, 'create'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.halaman.create');
        Route::get('/fasilitas/halaman/{id}/edit', [FasilitasHalamanController::class, 'edit'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.halaman.edit');
        Route::get('/fasilitas/pemesan', [FasilitasPemesanController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.pemesan.view');
        Route::get('/fasilitas/pemesan/{id}/ktp', [FasilitasPemesanController::class, 'viewKtp'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.pemesan.ktp');
        Route::get('/fasilitas/riwayat', [FasilitasRiwayatController::class, 'view'])
            ->middleware('permission:fasilitas.konfig')
            ->name('fasilitas.riwayat.view');
        //end Crud PROFILE WEBSITE
        //Start Crud LAYANAN
        Route::get('/layanan', [LayananController::class, 'view'])
            ->middleware('permission:layanan.konfig')
            ->name('layanan.view');
        Route::get('/layanan/create', [LayananController::class, 'create'])
            ->middleware('permission:layanan.konfig')
            ->name('layanan.create');
             Route::get('/layanan/edit/{id_layanan}', [LayananController::class, 'edit'])
            ->middleware('permission:layanan.konfig')
            ->name('layanan.edit');
        //end Crud LAYANAN
        //Start Crud PRODUK UMKM
        Route::get('/produk-umkm', [ProdukUmkmController::class, 'view'])
            ->middleware('permission:produk_umkm.view')
            ->name('produk-umkm.view');
        //end Crud PRODUK UMKM
        //Start Crud HASHTAG
        Route::get('/hashtag', [HashtagController::class, 'view'])
            ->middleware('permission:profile.konfig')
            ->name('hashtag.view');
        Route::get('/hashtag/search', [HashtagController::class,'search'])
            ->name('hashtag.search');
        //Start Crud HASHTAG
        //Start Crud AGENDA
        Route::get('/agenda', [AgendaController::class, 'view'])
            ->middleware('permission:agenda.konfig')
            ->name('agenda.view');
        //end Crud AGENDA
        //Start Crud POST
        Route::get('/berita', [BeritaController::class, 'view'])
            ->middleware('permission:post.konfig')
            ->name('berita.view');
        Route::get('/berita/create', [BeritaController::class, 'create'])
            ->middleware('permission:post.konfig')
            ->name('berita.create');
        Route::get('/berita/edit/{id}', [BeritaController::class, 'edit'])
            ->middleware('permission:post.konfig')
            ->name('berita.edit');
        Route::get('/post/{id}/cetak-persetujuan', [\App\Http\Controllers\PostCetakController::class, 'cetakPersetujuan'])
            ->middleware('permission:post.konfig')
            ->name('post.cetak-persetujuan');
        //end Crud POST
        //Start Crud INFO DAN TIPS
        Route::get('/info', [InfoController::class, 'view'])
            ->middleware('permission:post.konfig')
            ->name('info.view');
        Route::get('/info/create', [InfoController::class, 'create'])
            ->middleware('permission:post.konfig')
            ->name('info.create');
        Route::get('/info/edit/{id}', [InfoController::class, 'edit'])
            ->middleware('permission:post.konfig')
            ->name('info.edit');
        //end Crud INFO DAN TIPS
        //Start Crud ARTIKEL
        Route::get('/artikel', [ArtikelController::class, 'view'])
            ->middleware('permission:post.konfig')
            ->name('artikel.view');
        Route::get('/artikel/create', [ArtikelController::class, 'create'])
            ->middleware('permission:post.konfig')
            ->name('artikel.create');
        Route::get('/artikel/edit/{id}', [ArtikelController::class, 'edit'])
            ->middleware('permission:post.konfig')
            ->name('artikel.edit');
        //end Crud ARTIKEL
        //Start Crud FOTO
        Route::get('/foto', [FotoController::class, 'view'])
            ->middleware('permission:foto.konfig')
            ->name('foto.view');
        Route::get('/foto/create', [FotoController::class, 'create'])
            ->middleware('permission:foto.konfig')
            ->name('foto.create');
        Route::get('/foto/edit/{id}', [FotoController::class, 'edit'])
            ->middleware('permission:foto.konfig')
            ->name('foto.edit');
        Route::get('/foto/{id}/cetak-persetujuan', [\App\Http\Controllers\PostCetakController::class, 'cetakPersetujuanFoto'])
            ->middleware('permission:foto.konfig')
            ->name('foto.cetak-persetujuan');
        //end Crud FOTO
        //Start Crud VIDEO
        Route::get('/video', [VideoController::class, 'view'])
            ->middleware('permission:video.konfig')
            ->name('video.view');
        Route::get('/video/create', [VideoController::class, 'create'])
            ->middleware('permission:video.konfig')
            ->name('video.create');
        Route::get('/video/edit/{id}', [VideoController::class, 'edit'])
            ->middleware('permission:video.konfig')
            ->name('video.edit');
        Route::get('/video/{id}/cetak-persetujuan', [\App\Http\Controllers\PostCetakController::class, 'cetakPersetujuanVideo'])
            ->middleware('permission:video.konfig')
            ->name('video.cetak-persetujuan');
        //end Crud VIDEO
        //end Crud VIDEO
        //Start Crud KONTAK HELPDESK
        Route::get('/kontak', [KontakController::class, 'view'])
            ->middleware('permission:kontak.view')
            ->name('kontak.view');
        //end Crud KONTAK HELPDESK

        //Start PROFIL SAYA (ADMIN)
        Route::get('/profil-saya', [ProfileController::class, 'editAdmin'])->name('admin.profil.edit');
        Route::put('/profil-saya', [ProfileController::class, 'updateAdmin'])->name('admin.profil.update');
        Route::post('/profil-saya/foto', [ProfileController::class, 'updateFotoAdmin'])->name('admin.profil.foto');
        Route::put('/profil-saya/password', [ProfileController::class, 'updatePasswordAdmin'])->name('admin.profil.password');
        //end PROFIL SAYA (ADMIN)
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
