<!-- GLOBAL VIDEO PLAYER MODAL OVERLAY -->
<div class="site-video-modal-overlay" id="globalVideoModal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="video-modal-backdrop" id="videoModalBackdrop"></div>
    <div class="video-modal-dialog">
        <div class="video-modal-content">
            <div class="video-modal-header">
                <div class="video-modal-meta">
                    <span class="video-modal-badge" id="videoModalCategory">
                        <i class="fa-solid fa-video me-1"></i> VIDEO
                    </span>
                    <h3 class="video-modal-title" id="videoModalTitle">Pemutar Video</h3>
                </div>
                <button type="button" class="video-modal-close-btn" id="videoModalCloseBtn" aria-label="Tutup Pemutar Video" title="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="video-modal-body">
                <div class="video-responsive-wrapper">
                    <iframe id="videoModalIframe" src="" title="YouTube Video Player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
