/* ==========================================================================
   Wisata Bhumi Bambu Baturraden
   Mengelola navigasi mobile, sidebar staff, modal bukti bayar, modal
   konfirmasi kustom, toast notifikasi, dan format Rupiah Indonesia.
   ========================================================================== */
 
const bhumiRupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
});
 
function formatRupiah(amount) {
    return bhumiRupiah.format(Number(amount || 0));
}
 
/* Navbar Mobile & Efek Scroll Hero */
document.addEventListener('DOMContentLoaded', function () {
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
 
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }
 
    const siteHeader = document.getElementById('siteHeader');
    if (siteHeader && siteHeader.classList.contains('is-hero')) {
        function syncHeaderSurface() {
            if (window.scrollY > 48) {
                siteHeader.classList.add('is-scrolled');
            } else {
                siteHeader.classList.remove('is-scrolled');
            }
        }
        window.addEventListener('scroll', syncHeaderSurface, { passive: true });
        syncHeaderSurface();
    }
 
    const flashToast = document.getElementById('flashToast');
    if (flashToast) {
        setTimeout(function () {
            flashToast.style.opacity = '0';
            setTimeout(function () {
                flashToast.remove();
            }, 300);
        }, 5000);
    }
 
    const confirmYesBtn = document.getElementById('confirmModalYes');
    if (confirmYesBtn) {
        confirmYesBtn.addEventListener('click', function () {
            if (pendingConfirmForm) {
                const formToSubmit = pendingConfirmForm;
                pendingConfirmForm = null;
                closeConfirmModal();
                formToSubmit.submit();
            }
        });
    }
});
 
/* Drawer Sidebar Staff (Mobile) */
function toggleSidebar() {
    const sidebar = document.getElementById('dashboardSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (!sidebar || !overlay) return;
    sidebar.classList.toggle('is-open');
    overlay.classList.toggle('hidden');
}
 
/* Modal Pratinjau Bukti Pembayaran */
function openProofModal(imageUrl, title, subtitle) {
    const modal = document.getElementById('proofPreviewModal');
    if (!modal) return;
    document.getElementById('proofModalImg').src = imageUrl;
    document.getElementById('proofModalLink').href = imageUrl;
    document.getElementById('proofModalTitle').textContent = title || 'Bukti pembayaran';
    document.getElementById('proofModalSubtitle').textContent = subtitle || '';
    modal.classList.add('is-open');
}
 
function closeProofModal() {
    const modal = document.getElementById('proofPreviewModal');
    if (modal) modal.classList.remove('is-open');
}
 
/* Modal Konfirmasi Kustom (pengganti window.confirm) */
let pendingConfirmForm = null;
 
function confirmFormSubmit(formElement, title, message, confirmLabel, btnVariant) {
    const modal = document.getElementById('confirmModal');
    if (!modal) return true;
    pendingConfirmForm = formElement;
    document.getElementById('confirmModalTitle').textContent = title || 'Konfirmasi tindakan';
    document.getElementById('confirmModalMessage').textContent = message || '';
    const yesBtn = document.getElementById('confirmModalYes');
    yesBtn.textContent = confirmLabel || 'Lanjutkan';
    yesBtn.className = 'btn ' + (btnVariant === 'danger' ? 'btn-danger' : 'btn-primary');
    modal.classList.add('is-open');
    return false;
}
 
function closeConfirmModal() {
    pendingConfirmForm = null;
    const modal = document.getElementById('confirmModal');
    if (modal) modal.classList.remove('is-open');
}
