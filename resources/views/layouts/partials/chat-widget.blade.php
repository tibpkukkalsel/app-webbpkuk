@php
    $chatIdentitas = isset($identitas) ? $identitas : \App\Models\Identitas::all();
    $chatWaItem = $chatIdentitas->firstWhere('nama', 'Telepon(WA)')
        ?? $chatIdentitas->firstWhere('nama', 'Telepon (WA)')
        ?? $chatIdentitas->firstWhere('nama', 'Telepon WA')
        ?? $chatIdentitas->firstWhere('nama', 'WhatsApp')
        ?? $chatIdentitas->firstWhere('nama', 'WA')
        ?? $chatIdentitas->firstWhere('nama', 'No WA')
        ?? $chatIdentitas->firstWhere('nama', 'Telepon Wa')
        ?? $chatIdentitas->firstWhere('nama', 'Telepon WhatsApp');
    $chatWaNum = $chatWaItem?->keterangan ?? '08001001001';
    $chatWaClean = preg_replace('/[^0-9]/', '', $chatWaNum);
    if (str_starts_with($chatWaClean, '0')) {
        $chatWaClean = '62' . substr($chatWaClean, 1);
    }
    $chatWaLink = $chatWaItem?->link ?: ('https://wa.me/' . $chatWaClean);
@endphp

<!-- FLOATING CHAT MENU WIDGET -->
<div id="chatWidgetWrapper" class="chat-widget-wrapper">

    <!-- Floating Trigger Button -->
    <button type="button" id="chatWidgetToggleBtn" class="chat-widget-trigger" aria-label="Buka Menu Hubungi Kami" title="Hubungi Kami">
        <i class="fa-solid fa-comments chat-icon-main"></i>
    </button>

    <!-- Chat Action Menu -->
    <div id="chatWidgetMenu" class="chat-widget-menu" aria-hidden="true">
        <div class="chat-menu-header">
            <h4 class="m-0">Hubungi Kami</h4>
            <button type="button" id="chatWidgetCloseBtn" class="chat-menu-close" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="chat-menu-body">
            <a href="{{ $chatWaLink }}" target="_blank" rel="noopener noreferrer" class="chat-menu-btn">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Hubungi WhatsApp</span>
            </a>

            <a href="{{ route('website.kontak') }}" class="chat-menu-btn">
                <i class="fa-solid fa-headset"></i>
                <span>Kontak Helpdesk</span>
            </a>
        </div>
    </div>
</div>

<style>
.chat-widget-wrapper {
    position: fixed;
    bottom: 80px;
    right: 24px;
    z-index: 999998;
    font-family: var(--font-primary, 'Plus Jakarta Sans', sans-serif);
}

.chat-widget-wrapper button,
.chat-widget-wrapper a {
    font-family: var(--font-primary, 'Plus Jakarta Sans', sans-serif);
}

.chat-widget-trigger {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 10px;
    background: #ffffff;
    color: var(--color-primary-blue, #0ea5e9);
    border: 1px solid #cbd5e1;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
    transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    outline: none;
}

.chat-widget-trigger:hover,
.chat-widget-trigger:focus-visible,
.chat-widget-trigger.is-open {
    background: var(--color-primary-blue, #0ea5e9);
    color: #ffffff;
    border-color: var(--color-primary-blue, #0ea5e9);
}

.chat-icon-main {
    font-size: 1.2rem;
    line-height: 1;
}

.chat-widget-menu {
    position: fixed;
    bottom: 136px;
    right: 24px;
    width: 240px;
    max-width: calc(100vw - 32px);
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
    border: 1px solid #cbd5e1;
    overflow: hidden;
    visibility: hidden;
    opacity: 0;
    transform: translateY(6px);
    transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    z-index: 1000000;
}

.chat-widget-menu.is-active {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
}

.chat-menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
}

.chat-menu-header h4 {
    font-size: 0.92rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.chat-menu-close {
    background: transparent;
    border: none;
    width: 26px;
    height: 26px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 0.9rem;
    cursor: pointer;
}

.chat-menu-close:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.chat-menu-body {
    padding: 12px 14px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.chat-menu-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px 14px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #1e293b;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.chat-menu-btn i {
    font-size: 1rem;
    color: var(--color-primary-blue, #0ea5e9);
    width: 18px;
    text-align: center;
}

.chat-menu-btn:hover {
    background: #f0f9ff;
    border-color: var(--color-primary-blue, #0ea5e9);
    color: var(--color-primary-blue, #0ea5e9);
}

@media (max-width: 640px) {
    .chat-widget-wrapper {
        bottom: 138px !important;
        right: 16px !important;
    }
    .chat-widget-trigger {
        width: 44px !important;
        height: 44px !important;
        border-radius: 8px !important;
    }
    .chat-widget-menu {
        bottom: 190px !important;
        right: 16px !important;
        width: 240px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatToggleBtn = document.getElementById('chatWidgetToggleBtn');
    const chatMenu = document.getElementById('chatWidgetMenu');
    const chatCloseBtn = document.getElementById('chatWidgetCloseBtn');

    function openChatMenu() {
        const accessDrawer = document.getElementById('accessWidgetDrawer');
        if (accessDrawer && accessDrawer.classList.contains('is-active')) {
            accessDrawer.classList.remove('is-active');
            accessDrawer.setAttribute('aria-hidden', 'true');
        }

        if (chatMenu) {
            chatMenu.classList.add('is-active');
            chatMenu.setAttribute('aria-hidden', 'false');
        }
        if (chatToggleBtn) {
            chatToggleBtn.classList.add('is-open');
        }
    }

    function closeChatMenu() {
        if (chatMenu) {
            chatMenu.classList.remove('is-active');
            chatMenu.setAttribute('aria-hidden', 'true');
        }
        if (chatToggleBtn) {
            chatToggleBtn.classList.remove('is-open');
        }
    }

    if (chatToggleBtn) {
        chatToggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (chatMenu && chatMenu.classList.contains('is-active')) {
                closeChatMenu();
            } else {
                openChatMenu();
            }
        });
    }

    if (chatCloseBtn) {
        chatCloseBtn.addEventListener('click', closeChatMenu);
    }

    document.addEventListener('click', function(e) {
        if (chatMenu && chatMenu.classList.contains('is-active') && !chatMenu.contains(e.target) && !chatToggleBtn.contains(e.target)) {
            closeChatMenu();
        }
    });
});
</script>
