<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Tentang;
use App\Models\Identitas;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function view(Request $request)
    {
        $search = trim($request->query('q', ''));
        $statusAgenda = trim($request->query('status_agenda', ''));
        $bulan = $request->query('bulan');
        $tglDari = $request->query('tgl_dari');
        $tglSampai = $request->query('tgl_sampai');

        $nowWita = \Carbon\Carbon::now('Asia/Makassar');
        $currentYear = (int) $nowWita->format('Y');
        $today = $nowWita->format('Y-m-d');

        // Default tampilkan kegiatan di tahun berjalan jika tidak ada filter aktif yang dipilih
        $tahunParam = $request->query('tahun');
        $hasManualFilter = !empty($search) || !empty($statusAgenda) || !empty($bulan) || !empty($tglDari) || !empty($tglSampai);
        if ($tahunParam === null && !$hasManualFilter) {
            $tahun = (string) $currentYear;
        } else {
            $tahun = $tahunParam;
        }

        $query = Agenda::where('status', 1);

        // Filter Pencarian Kata Kunci
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('tempat', 'like', "%{$search}%");
            });
        }

        // Filter Status Agenda (Sedang Berlangsung, Akan Datang, Selesai) - WITA (Asia/Makassar)
        if ($statusAgenda === 'active') {
            $query->where('tgl_awal', '<=', $today)
                  ->where(function ($q) use ($today) {
                      $q->where('tgl_akhir', '>=', $today)
                        ->orWhereNull('tgl_akhir');
                  });
        } elseif ($statusAgenda === 'upcoming') {
            $query->where('tgl_awal', '>', $today);
        } elseif ($statusAgenda === 'ended') {
            $query->where(function ($q) use ($today) {
                $q->where(function ($q2) use ($today) {
                    $q2->whereNotNull('tgl_akhir')->where('tgl_akhir', '<', $today);
                })->orWhere(function ($q2) use ($today) {
                    $q2->whereNull('tgl_akhir')->where('tgl_awal', '<', $today);
                });
            });
        }

        // Filter Bulan
        if (!empty($bulan) && is_numeric($bulan)) {
            $query->where(function ($q) use ($bulan) {
                $q->whereMonth('tgl_awal', $bulan)
                  ->orWhereMonth('tgl_akhir', $bulan);
            });
        }

        // Filter Tahun
        if (!empty($tahun) && is_numeric($tahun)) {
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tgl_awal', $tahun)
                  ->orWhereYear('tgl_akhir', $tahun);
            });
        }

        // Filter Rentang Tanggal Spesifik
        if (!empty($tglDari)) {
            $query->where(function ($q) use ($tglDari) {
                $q->where('tgl_awal', '>=', $tglDari)
                  ->orWhere('tgl_akhir', '>=', $tglDari);
            });
        }
        if (!empty($tglSampai)) {
            $query->where(function ($q) use ($tglSampai) {
                $q->where('tgl_awal', '<=', $tglSampai);
            });
        }

        $agendas = $query->orderBy('tgl_awal', 'desc')
            ->orderBy('id_agenda', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Data Tahun Unik untuk Dropdown Filter
        $availableYears = Agenda::where('status', 1)
            ->selectRaw('YEAR(tgl_awal) as y')
            ->whereNotNull('tgl_awal')
            ->union(
                Agenda::where('status', 1)
                    ->selectRaw('YEAR(tgl_akhir) as y')
                    ->whereNotNull('tgl_akhir')
            )
            ->pluck('y')
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->toArray();

        if (!in_array($currentYear, $availableYears)) {
            array_unshift($availableYears, $currentYear);
            rsort($availableYears);
        }

        // Hitung ringkasan jumlah agenda berdasarkan status (WITA) mengikuti filter tahun aktif
        $countScope = function () use ($tahun) {
            $q = Agenda::where('status', 1);
            if (!empty($tahun) && is_numeric($tahun)) {
                $q->where(function ($sub) use ($tahun) {
                    $sub->whereYear('tgl_awal', $tahun)
                        ->orWhereYear('tgl_akhir', $tahun);
                });
            }
            return $q;
        };

        $statusCounts = [
            'all'      => $countScope()->count(),
            'active'   => $countScope()
                ->where('tgl_awal', '<=', $today)
                ->where(function ($q) use ($today) {
                    $q->where('tgl_akhir', '>=', $today)->orWhereNull('tgl_akhir');
                })->count(),
            'upcoming' => $countScope()->where('tgl_awal', '>', $today)->count(),
            'ended'    => $countScope()
                ->where(function ($q) use ($today) {
                    $q->where(function ($q2) use ($today) {
                        $q2->whereNotNull('tgl_akhir')->where('tgl_akhir', '<', $today);
                    })->orWhere(function ($q2) use ($today) {
                        $q2->whereNull('tgl_akhir')->where('tgl_awal', '<', $today);
                    });
                })->count(),
        ];

        // Data ringan agenda aktif untuk kalender interaktif mengikuti cakupan tahun terpilih
        $calendarAgendas = $countScope()
            ->orderBy('tgl_awal', 'asc')
            ->get(['id_agenda', 'nama', 'slug', 'tgl_awal', 'tgl_akhir', 'jam_mulai', 'jam_akhir', 'tempat', 'deskripsi']);

        $hasActiveFilter = !empty($search)
            || !empty($statusAgenda)
            || !empty($bulan)
            || ($request->has('tahun') && $request->query('tahun') !== (string) $currentYear)
            || !empty($tglDari)
            || !empty($tglSampai);

        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.agenda.view', compact(
            'agendas',
            'search',
            'statusAgenda',
            'bulan',
            'tahun',
            'currentYear',
            'tglDari',
            'tglSampai',
            'availableYears',
            'statusCounts',
            'calendarAgendas',
            'hasActiveFilter',
            'tentang',
            'identitas'
        ));
    }

    public function detail(Request $request, $slug)
    {
        $agenda = Agenda::where('status', 1)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                  ->orWhere('id_agenda', $slug);
            })
            ->firstOrFail();

        $tentang = Tentang::all();
        $identitas = Identitas::all();

        return view('websites.agenda.detail', compact(
            'agenda',
            'tentang',
            'identitas'
        ));
    }
}
