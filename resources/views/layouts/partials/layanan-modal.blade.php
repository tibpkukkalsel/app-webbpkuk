<!-- MODAL LAYANAN LAINNYA DIALOG -->
<div class="layanan-modal-overlay" id="layananLainnyaModal" aria-hidden="true">
    <div class="layanan-modal-backdrop" id="layananModalBackdrop"></div>
    <div class="layanan-modal-dialog">
        <div class="layanan-modal-content">
            <!-- Modal Header -->
            <div class="layanan-modal-header">
                <div class="modal-header-title">
                    <div>
                        <h3 class="modal-main-heading">Portal Layanan Balai Pelatihan Koperasi dan Usaha Kecil Provinsi
                            Kalimantan Selatan</h3>
                    </div>
                </div>
                <button type="button" class="layanan-modal-close" id="layananModalClose" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body: Services Grid (2 Columns) -->
            <div class="layanan-modal-body">
                <div class="layanan-grid-container">

                    <!-- Item 1: Layanan Kemasan -->
                    <a href="https://pusatlayanankemasankalsel.com/" target="_blank" rel="noopener noreferrer"
                        class="layanan-item-card">
                        <div class="layanan-item-icon-box">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div class="layanan-item-info">
                            <h4 class="layanan-item-title">
                                Layanan Kemasan <i
                                    class="fa-solid fa-arrow-up-right-from-square external-link-icon"></i>
                            </h4>
                            <p class="layanan-item-desc">Pusat desain &amp; konsultasi rumah kemasan UMKM Kalsel.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right layanan-arrow-icon"></i>
                    </a>

                    <!-- Item 2: Identifikasi Kebutuhan Pelatihan -->
                    <a href="{{ url('/layanan/identifikasi-kebutuhan-diklat') }}" class="layanan-item-card">
                        <div class="layanan-item-icon-box">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                        <div class="layanan-item-info">
                            <h4 class="layanan-item-title">Identifikasi Kebutuhan Pelatihan</h4>
                            <p class="layanan-item-desc">Formulir usulan dan survei kebutuhan pelatihan.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right layanan-arrow-icon"></i>
                    </a>

                    <!-- Item 3: Sertifikat Elektronik -->
                    <a href="{{ url('/layanan/sertifikat-elektronik') }}" class="layanan-item-card">
                        <div class="layanan-item-icon-box">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div class="layanan-item-info">
                            <h4 class="layanan-item-title">Sertifikat Elektronik</h4>
                            <p class="layanan-item-desc">Verifikasi keabsahan &amp; download e-sertifikat alumni pelatihan.
                            </p>
                        </div>
                        <i class="fa-solid fa-chevron-right layanan-arrow-icon"></i>
                    </a>

                    <!-- Item 4: Survei Kepuasan Diklat -->
                    <a href="{{ url('/layanan/survei-kepuasan-diklat') }}" class="layanan-item-card">
                        <div class="layanan-item-icon-box">
                            <i class="fa-solid fa-square-poll-vertical"></i>
                        </div>
                        <div class="layanan-item-info">
                            <h4 class="layanan-item-title">Survei Kepuasan Diklat</h4>
                            <p class="layanan-item-desc">Kuesioner evaluasi dan penilaian mutu penyelenggaraan
                                pelatihan.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right layanan-arrow-icon"></i>
                    </a>

                    <!-- Item 5: Sewa Fasilitas -->
                    <a href="{{ url('/layanan/pemanfaatan-fasilitas') }}" class="layanan-item-card">
                        <div class="layanan-item-icon-box">
                            <i class="fa-solid fa-building-user"></i>
                        </div>
                        <div class="layanan-item-info">
                            <h4 class="layanan-item-title">Sewa Fasilitas</h4>
                            <p class="layanan-item-desc">Sewa gedung aula, kelas dan asrama.</p>
                        </div>
                        <i class="fa-solid fa-chevron-right layanan-arrow-icon"></i>
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const openLayananBtn = document.getElementById('openLayananLainnyaBtn');
        const mobileLayananBtn = document.getElementById('mobileLayananModalBtn');
        const layananModal = document.getElementById('layananLainnyaModal');
        const layananBackdrop = document.getElementById('layananModalBackdrop');
        const layananClose = document.getElementById('layananModalClose');

        function closeOpenMobileSheets() {
            document.querySelectorAll('.mobile-bottom-sheet.active').forEach(el => el.classList.remove('active'));
            const backdrop = document.getElementById('mobileSheetBackdrop');
            if (backdrop) backdrop.classList.remove('active');
            document.querySelectorAll('.mobile-nav-item[data-sheet].active').forEach(el => el.classList.remove('active'));
        }

        function openLayananModal() {
            if (!layananModal) return;
            closeOpenMobileSheets();
            layananModal.classList.add('is-active');
            layananModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeLayananModal() {
            if (!layananModal) return;
            layananModal.classList.remove('is-active');
            layananModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        if (openLayananBtn) openLayananBtn.addEventListener('click', openLayananModal);
        if (mobileLayananBtn) {
            mobileLayananBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (layananModal && layananModal.classList.contains('is-active')) {
                    closeLayananModal();
                } else {
                    openLayananModal();
                }
            });
        }
        if (layananBackdrop) layananBackdrop.addEventListener('click', closeLayananModal);
        if (layananClose) layananClose.addEventListener('click', closeLayananModal);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && layananModal && layananModal.classList.contains('is-active')) {
                closeLayananModal();
            }
        });
    });
</script>
