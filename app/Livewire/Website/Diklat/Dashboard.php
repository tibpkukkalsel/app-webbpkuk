<?php

namespace App\Livewire\Website\Diklat;

use App\Models\GisJenisDiklat;
use App\Models\GisRealisasi;
use App\Models\GisTarget;
use App\Models\GisWilayah;
use Livewire\Component;

class Dashboard extends Component
{
    public $filterTahun = '';
    public $filterJenisSdm = '';
    public $selectedWilayahId = null;

    public function mount()
    {
        $latestTahun = GisTarget::select('tahun')
            ->union(GisRealisasi::select('tahun'))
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
        // 1. Dropdown Filter Options (Target & Realisasi Years)
        $tahunOptions = GisTarget::select('tahun')
            ->union(GisRealisasi::select('tahun'))
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $wilayahs = GisWilayah::where('status', 1)->orderBy('nama')->get();

        // Default empty states when filterTahun is not selected
        $totalTargetPeserta = 0;
        $totalPeserta = 0;

        $mapData = [];
        $selectedWilayah = null;
        $selectedSummaryTable = collect();
        $overallSummaryTable = collect();
        $targetList = collect();

        // ONLY CALCULATE DATA WHEN filterTahun IS SELECTED
        if ($this->filterTahun) {
            // 1. Filtered Target Query (Global target APBD)
            $targetQuery = GisTarget::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)));

            $totalTargetPeserta = (clone $targetQuery)->sum('target_peserta');

            // 2. Filtered Realisasi Query (Alumni Terlatih)
            $realisasiQuery = GisRealisasi::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)));

            $totalPeserta = (clone $realisasiQuery)->sum('jumlah_peserta');

            // 3. Wilayahs & Map Data (Target & Realisasi)
            foreach ($wilayahs as $w) {
                // 1) Target / Kuota Peserta
                $wTrg = GisTarget::where('id_wilayah', $w->id_wilayah)
                    ->where('tahun', $this->filterTahun)
                    ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                    ->sum('target_peserta');

                // 2) Realisasi Alumni
                $wReal = GisRealisasi::where('id_wilayah', $w->id_wilayah)
                    ->where('tahun', $this->filterTahun)
                    ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                    ->sum('jumlah_peserta');

                $mapData[] = [
                    'id_wilayah' => $w->id_wilayah,
                    'kode_bps'   => $w->kode_bps,
                    'nama'       => $w->nama,
                    'jenis'      => $w->jenis,
                    'latitude'   => $w->latitude,
                    'longitude'  => $w->longitude,
                    'target'     => $wTrg,
                    'realisasi'  => $wReal,
                    'peserta'    => $wReal,
                ];
            }

            // 4. Selected Region Detail Data Matrix
            if ($this->selectedWilayahId) {
                $selectedWilayah = GisWilayah::find($this->selectedWilayahId);
                if ($selectedWilayah) {
                    $targetDetails = GisTarget::where('id_wilayah', $this->selectedWilayahId)
                        ->where('tahun', $this->filterTahun)
                        ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                        ->selectRaw('id_jenis_diklat, SUM(target_peserta) as total_target')
                        ->groupBy('id_jenis_diklat')
                        ->pluck('total_target', 'id_jenis_diklat');

                    $realDetails = GisRealisasi::where('id_wilayah', $this->selectedWilayahId)
                        ->where('tahun', $this->filterTahun)
                        ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                        ->selectRaw('id_jenis_diklat, SUM(jumlah_peserta) as total_peserta')
                        ->groupBy('id_jenis_diklat')
                        ->pluck('total_peserta', 'id_jenis_diklat');

                    $allJenisIds = $targetDetails->keys()
                        ->merge($realDetails->keys())
                        ->unique();

                    $jenisDiklats = GisJenisDiklat::whereIn('id_jenis_diklat', $allJenisIds)->get();

                    foreach ($jenisDiklats as $jd) {
                        $trg = $targetDetails->get($jd->id_jenis_diklat, 0);
                        $alm = $realDetails->get($jd->id_jenis_diklat, 0);
                        $persen = $trg > 0 ? round(($alm / $trg) * 100) : 0;

                        $selectedSummaryTable->push([
                            'nama_diklat' => $jd->nama,
                            'jenis_sdm'   => $jd->jenis_sdm,
                            'target'      => $trg,
                            'alumni'      => $alm,
                            'persen'      => $persen,
                        ]);
                    }
                }
            }

            // 5. OVERALL SUMMARY MATRIX CALCULATION (FOR SELECTED YEAR)
            $allTrgDetails = GisTarget::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                ->selectRaw('id_jenis_diklat, SUM(target_peserta) as total_target')
                ->groupBy('id_jenis_diklat')
                ->pluck('total_target', 'id_jenis_diklat');

            $allRealDetails = GisRealisasi::query()
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                ->selectRaw('id_jenis_diklat, SUM(jumlah_peserta) as total_peserta')
                ->groupBy('id_jenis_diklat')
                ->pluck('total_peserta', 'id_jenis_diklat');

            $allJenisIds = $allTrgDetails->keys()->merge($allRealDetails->keys())->unique();
            $allJenisDiklats = GisJenisDiklat::whereIn('id_jenis_diklat', $allJenisIds)->get();

            foreach ($allJenisDiklats as $jd) {
                $target = $allTrgDetails->get($jd->id_jenis_diklat, 0);
                $alumni = $allRealDetails->get($jd->id_jenis_diklat, 0);
                $persen = $target > 0 ? round(($alumni / $target) * 100) : ($alumni > 0 ? 100 : 0);

                $overallSummaryTable->push([
                    'nama_diklat' => $jd->nama,
                    'jenis_sdm'   => $jd->jenis_sdm,
                    'target'      => $target,
                    'alumni'      => $alumni,
                    'persen'      => $persen,
                ]);
            }

            // 6. Target List with Realisasi & Percentage
            $realisasiMap = GisRealisasi::where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                ->selectRaw('id_jenis_diklat, SUM(jumlah_peserta) as total_alumni')
                ->groupBy('id_jenis_diklat')
                ->pluck('total_alumni', 'id_jenis_diklat');

            $targets = GisTarget::with('jenisDiklat')
                ->where('tahun', $this->filterTahun)
                ->when($this->filterJenisSdm, fn($q) => $q->whereHas('jenisDiklat', fn($j) => $j->where('jenis_sdm', $this->filterJenisSdm)))
                ->where('status', 1)
                ->orderBy('id_target', 'desc')
                ->get();

            foreach ($targets as $t) {
                $alumni = $realisasiMap->get($t->id_jenis_diklat, 0);
                $target = $t->target_peserta;
                $persen = $target > 0 ? round(($alumni / $target) * 100) : ($alumni > 0 ? 100 : 0);

                $targetList->push([
                    'id_target'   => $t->id_target,
                    'nama_diklat' => $t->jenisDiklat->nama ?? '-',
                    'jenis_sdm'   => $t->jenisDiklat->jenis_sdm ?? '',
                    'target'      => $target,
                    'alumni'      => $alumni,
                    'persen'      => $persen,
                ]);
            }

            if (count($mapData) > 0) {
                $this->dispatch('initGisMap', mapData: $mapData);
            }
        }

        return view('livewire.website.diklat.dashboard', compact(
            'totalTargetPeserta',
            'totalPeserta',
            'wilayahs',
            'mapData',
            'selectedWilayah',
            'selectedSummaryTable',
            'overallSummaryTable',
            'tahunOptions',
            'targetList'
        ));
    }
}
