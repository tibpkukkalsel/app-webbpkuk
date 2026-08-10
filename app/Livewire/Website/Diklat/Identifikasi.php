<?php

namespace App\Livewire\Website\Diklat;

use App\Models\GisIdentifikasi;
use App\Models\GisIdentifikasiDetail;
use App\Models\GisJenisDiklat;
use App\Models\GisWilayah;
use Livewire\Component;

class Identifikasi extends Component
{
    public $filterTahun = '';
    public $filterJenisSdm = '';
    public $selectedWilayahId = null;

    public function mount()
    {
        $latestTahun = GisIdentifikasi::select('tahun')
            ->orderBy('tahun', 'desc')
            ->value('tahun');

        if ($latestTahun) {
            $this->filterTahun = (string) $latestTahun;
        }
    }

    public function selectWilayah($idWilayah)
    {
        if ($this->selectedWilayahId == $idWilayah) {
            $this->selectedWilayahId = null;
            $this->dispatch('resetMapZoom');
        } else {
            $this->selectedWilayahId = $idWilayah;

            $wilayah = GisWilayah::find($idWilayah);
            if ($wilayah && $wilayah->latitude && $wilayah->longitude) {
                $this->dispatch('focusWilayahOnMap', [
                    'id_wilayah' => (int) $wilayah->id_wilayah,
                    'latitude'   => (float) $wilayah->latitude,
                    'longitude'  => (float) $wilayah->longitude,
                    'nama'       => $wilayah->nama,
                ]);
            }
        }
    }

    public function updatedFilterTahun()
    {
        $this->selectedWilayahId = null;
    }

    public function resetFilters()
    {
        $this->filterTahun = '';
        $this->filterJenisSdm = '';
        $this->selectedWilayahId = null;

        $this->dispatch('resetMapZoom');
    }

    public function render()
    {
        // 1. Dropdown Filter Options (only years available in GisIdentifikasi)
        $tahunOptions = GisIdentifikasi::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $wilayahs = GisWilayah::where('status', 1)->orderBy('nama')->get();

        // Default empty states
        $totalResponden = 0;
        $totalKebutuhan = 0;

        $mapData = [];
        $selectedWilayah = null;
        $selectedWilayahResponden = 0;
        $selectedSummaryTable = collect();
        $rankingKebutuhan = collect();

        // ONLY CALCULATE DATA WHEN filterTahun IS SELECTED
        if ($this->filterTahun) {
            // 1. Filtered Identifikasi Query
            $identifikasiQuery = GisIdentifikasi::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm));

            $totalResponden = (clone $identifikasiQuery)->sum('jumlah_responden');

            $identifikasiIds = (clone $identifikasiQuery)->pluck('id_identifikasi');
            $totalKebutuhan = GisIdentifikasiDetail::whereIn('id_identifikasi', $identifikasiIds)->sum('jumlah_responden');

            // 2. Map Data for 13 Regencies/Cities
            foreach ($wilayahs as $w) {
                // 1) Responden IKP
                $wResp = GisIdentifikasi::where('id_wilayah', $w->id_wilayah)
                    ->where('tahun', $this->filterTahun)
                    ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm))
                    ->sum('jumlah_responden');

                // 2) Kebutuhan (Total Usulan dari Detail IKP)
                $wIdntIds = GisIdentifikasi::where('id_wilayah', $w->id_wilayah)
                    ->where('tahun', $this->filterTahun)
                    ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm))
                    ->pluck('id_identifikasi');
                $wKeb = GisIdentifikasiDetail::whereIn('id_identifikasi', $wIdntIds)->sum('jumlah_responden');

                $mapData[] = [
                    'id_wilayah' => $w->id_wilayah,
                    'kode_bps'   => $w->kode_bps,
                    'nama'       => $w->nama,
                    'jenis'      => $w->jenis,
                    'latitude'   => $w->latitude,
                    'longitude'  => $w->longitude,
                    'responden'  => $wResp,
                    'kebutuhan'  => $wKeb,
                ];
            }

            // 3. Selected Region Detail Breakdown
            if ($this->selectedWilayahId) {
                $selectedWilayah = GisWilayah::find($this->selectedWilayahId);
                if ($selectedWilayah) {
                    $selectedWilayahResponden = GisIdentifikasi::where('id_wilayah', $this->selectedWilayahId)
                        ->where('tahun', $this->filterTahun)
                        ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm))
                        ->sum('jumlah_responden');

                    $idntIds = GisIdentifikasi::where('id_wilayah', $this->selectedWilayahId)
                        ->where('tahun', $this->filterTahun)
                        ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm))
                        ->pluck('id_identifikasi');

                    $idntDetails = GisIdentifikasiDetail::whereIn('id_identifikasi', $idntIds)
                        ->selectRaw('id_jenis_diklat, SUM(jumlah_responden) as total_responden')
                        ->groupBy('id_jenis_diklat')
                        ->pluck('total_responden', 'id_jenis_diklat');

                    $jenisDiklats = GisJenisDiklat::whereIn('id_jenis_diklat', $idntDetails->keys())->get();

                    foreach ($jenisDiklats as $jd) {
                        $keb = $idntDetails->get($jd->id_jenis_diklat, 0);

                        $selectedSummaryTable->push([
                            'nama_diklat' => $jd->nama,
                            'jenis_sdm'   => $jd->jenis_sdm,
                            'kebutuhan'   => $keb,
                        ]);
                    }
                    $selectedSummaryTable = $selectedSummaryTable->sortByDesc('kebutuhan')->values();
                }
            }

            // 4. Ranking Kebutuhan Pelatihan Paling Diminati Responden (Overall Year)
            $allIdntIds = GisIdentifikasi::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->where('jenis_sdm', $this->filterJenisSdm))
                ->pluck('id_identifikasi');

            $allIdntDetails = GisIdentifikasiDetail::whereIn('id_identifikasi', $allIdntIds)
                ->selectRaw('id_jenis_diklat, SUM(jumlah_responden) as total_kebutuhan')
                ->groupBy('id_jenis_diklat')
                ->orderByDesc('total_kebutuhan')
                ->get();

            $jenisDiklatMap = GisJenisDiklat::whereIn('id_jenis_diklat', $allIdntDetails->pluck('id_jenis_diklat'))
                ->get()
                ->keyBy('id_jenis_diklat');

            foreach ($allIdntDetails as $det) {
                $jd = $jenisDiklatMap->get($det->id_jenis_diklat);
                if ($jd) {
                    $rankingKebutuhan->push([
                        'id_jenis_diklat' => $jd->id_jenis_diklat,
                        'nama_diklat'     => $jd->nama,
                        'jenis_sdm'       => $jd->jenis_sdm,
                        'total_usulan'    => $det->total_kebutuhan,
                    ]);
                }
            }

            if (count($mapData) > 0) {
                $this->dispatch('initGisMap', mapData: $mapData);
            }
        }

        return view('livewire.website.diklat.identifikasi', compact(
            'totalResponden',
            'totalKebutuhan',
            'wilayahs',
            'mapData',
            'selectedWilayah',
            'selectedWilayahResponden',
            'selectedSummaryTable',
            'rankingKebutuhan',
            'tahunOptions'
        ));
    }
}
