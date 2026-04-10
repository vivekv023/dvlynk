<script>
const cardUrl = '{{ route("card.show", $card->slug) }}';
const cardQrImageUrl = '{{ route("card.qr-image", $card->slug) }}';
const cardTitle = '{{ $card->full_name }}';

function openModal(name) {
    const modal = document.getElementById(name + 'Modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(name) {
    const modal = document.getElementById(name + 'Modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

function copyLink() {
    navigator.clipboard.writeText(cardUrl).then(() => {
        const btn = event.target.closest('button');
        if (btn) {
            const icon = btn.querySelector('i');
            if (icon) icon.className = 'fas fa-check';
            btn.classList.add('bg-green-500');
            setTimeout(() => {
                if (icon) icon.className = 'fas fa-copy';
                btn.classList.remove('bg-green-500');
            }, 2000);
        }
    });
}

function shareTo(platform) {
    const text = encodeURIComponent('Check out this digital business card: ' + cardTitle);
    const url = encodeURIComponent(cardUrl);
    
    const urls = {
        whatsapp: `https://wa.me/?text=${text}%20${url}`,
        telegram: `https://t.me/share/url?url=${url}&text=${text}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${url}`,
        twitter: `https://twitter.com/intent/tweet?text=${text}&url=${url}`
    };
    
    if (urls[platform]) {
        window.open(urls[platform], '_blank');
    }
}

function shareNative() {
    if (navigator.share) {
        navigator.share({
            title: cardTitle,
            text: 'Check out this digital business card',
            url: cardUrl
        }).catch(() => {});
    } else {
        copyLink();
    }
}

function downloadQR() {
    fetch(cardQrImageUrl)
        .then(response => response.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = '{{ $card->slug }}-qrcode.png';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        });
}

function copyAddress() {
    const address = '{{ $card->address }}';
    navigator.clipboard.writeText(address).then(() => {
        Toast.success('Address copied to clipboard!');
    });
}

// Legacy functions for backward compatibility
function showShareModal() { openModal('share'); }
function hideShareModal() { closeModal('share'); }
function closeShareModal(e) { if (e.target === e.currentTarget) closeModal('share'); }
function shareToWhatsApp() { shareTo('whatsapp'); }
function shareToTelegram() { shareTo('telegram'); }
function shareToLinkedIn() { shareTo('linkedin'); }
function shareToTwitter() { shareTo('twitter'); }

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.fixed.inset-0').forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });
        document.body.style.overflow = '';
    }
});

// Prevent modal close when clicking inside modal content
document.querySelectorAll('.fixed.inset-0').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    });
});

// Service Worker Registration
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/service-worker.js')
        .then(reg => console.log('Service Worker registered'))
        .catch(err => console.log('Service Worker registration failed'));
}
</script>
