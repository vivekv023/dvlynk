@extends('layouts.app')

@section('content')
<div class="py-6 px-4">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl lg:text-3xl font-bold text-surface-900 dark:text-white">My Cards</h1>
                <p class="text-surface-500 dark:text-surface-400 mt-1">Manage your digital business cards</p>
            </div>
            <a href="{{ route('cards.create') }}" class="inline-flex items-center justify-center gap-2 gradient-primary text-white font-semibold px-6 py-3 rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all duration-300 shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create New Card
            </a>
        </div>

        @if($cards->isEmpty())
            <div class="bg-white dark:bg-surface-800 rounded-2xl shadow-soft border border-surface-200 dark:border-surface-700 p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-primary-100 to-accent-100 dark:from-primary-900/30 dark:to-accent-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-surface-900 dark:text-white mb-2">No cards yet</h3>
                <p class="text-surface-500 dark:text-surface-400 mb-8 max-w-md mx-auto">Create your first digital business card and start sharing your contact info professionally.</p>
                <a href="{{ route('cards.create') }}" class="inline-flex items-center gap-2 px-8 py-4 gradient-primary text-white font-bold rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Your First Card
                </a>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($cards as $card)
                <div class="group bg-white dark:bg-surface-800 rounded-2xl shadow-soft border border-surface-200 dark:border-surface-700 overflow-hidden hover:shadow-soft-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="h-28 bg-gradient-to-br from-primary-500 via-primary-600 to-accent-500 relative">
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"20\" height=\"20\" viewBox=\"0 0 20 20\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Ccircle cx=\"3\" cy=\"3\" r=\"3\"/%3E%3C/g%3E%3C/svg%3E')]"></div>
                        <span class="absolute top-4 right-4 px-3 py-1 text-xs font-semibold rounded-full backdrop-blur-sm {{ $card->is_active ? 'bg-white/20 text-white' : 'bg-surface-900/50 text-white' }}">
                            {{ $card->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="p-6 -mt-14 relative">
                        <div class="flex items-end justify-between mb-4">
                            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-2xl border-4 border-white dark:border-surface-800 shadow-xl object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="flex gap-2">
                                <a href="{{ route('card.show', $card->slug) }}" target="_blank" class="p-2 bg-surface-100 dark:bg-surface-700 rounded-lg hover:bg-surface-200 dark:hover:bg-surface-600 transition-colors" title="View Card">
                                    <svg class="w-5 h-5 text-surface-600 dark:text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('cards.edit', $card) }}" class="p-2 bg-surface-100 dark:bg-surface-700 rounded-lg hover:bg-surface-200 dark:hover:bg-surface-600 transition-colors" title="Edit Card">
                                    <svg class="w-5 h-5 text-surface-600 dark:text-surface-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <h3 class="font-bold text-lg text-surface-900 dark:text-white group-hover:text-primary-600 transition-colors">{{ $card->full_name }}</h3>
                        <p class="text-surface-500 dark:text-surface-400 text-sm">{{ $card->designation ?? 'No designation' }}</p>
                        @if($card->company_name)
                            <p class="text-surface-400 dark:text-surface-500 text-xs mt-0.5">{{ $card->company_name }}</p>
                        @endif
                        
                        <div class="grid grid-cols-3 gap-3 mt-5 py-4 border-t border-b border-surface-100 dark:border-surface-700">
                            <div class="text-center">
                                <p class="text-xl font-bold text-surface-900 dark:text-white">{{ $card->views_count }}</p>
                                <p class="text-xs text-surface-400">Views</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-surface-900 dark:text-white">{{ $card->qr_scans_count }}</p>
                                <p class="text-xs text-surface-400">Scans</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-surface-900 dark:text-white">{{ $card->leads_count }}</p>
                                <p class="text-xs text-surface-400">Leads</p>
                            </div>
                        </div>

                        <div class="flex gap-2 mt-4">
                            <button onclick="copyCardLink('{{ route('card.show', $card->slug) }}')" class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-surface-100 dark:bg-surface-700 text-surface-700 dark:text-surface-300 rounded-xl hover:bg-surface-200 dark:hover:bg-surface-600 transition-colors font-medium text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                                Copy Link
                            </button>
                            <button onclick="shareCard('{{ route('card.show', $card->slug) }}', '{{ $card->full_name }}')" class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 gradient-primary text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/25 transition-all font-medium text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                Share
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div id="shareModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 backdrop-blur-sm" onclick="closeShareModal(event)">
    <div class="bg-white dark:bg-surface-800 rounded-3xl p-6 w-full max-w-sm transform transition-all" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-surface-900 dark:text-white">Share Card</h3>
            <button onclick="hideShareModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-100 dark:hover:bg-surface-700 transition-colors">
                <svg class="w-5 h-5 text-surface-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="mb-6">
            <label class="text-xs text-surface-500 dark:text-surface-400 mb-2 block">Card Link</label>
            <div class="flex gap-2">
                <input type="text" id="cardUrl" readonly class="flex-1 px-4 py-3 bg-surface-50 dark:bg-surface-700 border border-surface-200 dark:border-surface-600 rounded-xl text-sm text-surface-600 dark:text-surface-300">
                <button onclick="copyLink()" class="px-4 py-3 gradient-primary text-white rounded-xl hover:shadow-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-4 gap-3">
            <button onclick="shareToWhatsApp()" class="flex flex-col items-center gap-2 p-3 bg-green-50 dark:bg-green-900/20 rounded-xl hover:bg-green-100 dark:hover:bg-green-900/30 transition-colors">
                <div class="w-11 h-11 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <span class="text-xs text-surface-600 dark:text-surface-400 font-medium">WhatsApp</span>
            </button>
            <button onclick="shareToTelegram()" class="flex flex-col items-center gap-2 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors">
                <div class="w-11 h-11 bg-blue-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                    </svg>
                </div>
                <span class="text-xs text-surface-600 dark:text-surface-400 font-medium">Telegram</span>
            </button>
            <button onclick="shareToLinkedIn()" class="flex flex-col items-center gap-2 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-xl hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-colors">
                <div class="w-11 h-11 bg-blue-700 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </div>
                <span class="text-xs text-surface-600 dark:text-surface-400 font-medium">LinkedIn</span>
            </button>
            <button onclick="shareNative()" class="flex flex-col items-center gap-2 p-3 bg-surface-100 dark:bg-surface-700 rounded-xl hover:bg-surface-200 dark:hover:bg-surface-600 transition-colors">
                <div class="w-11 h-11 bg-surface-700 dark:bg-surface-600 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                </div>
                <span class="text-xs text-surface-600 dark:text-surface-400 font-medium">More</span>
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let currentCardUrl = '';
    let currentCardTitle = '';

    function copyCardLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            Toastify({
                text: "Link copied to clipboard!",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "center",
                backgroundColor: "#10b981",
            }).showToast();
        });
    }

    function shareCard(url, name) {
        currentCardUrl = url;
        currentCardTitle = name + ' - Digital Business Card';
        document.getElementById('cardUrl').value = url;
        const modal = document.getElementById('shareModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function hideShareModal() {
        const modal = document.getElementById('shareModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function closeShareModal(event) {
        if (event.target === event.currentTarget) {
            hideShareModal();
        }
    }

    function copyLink() {
        navigator.clipboard.writeText(currentCardUrl).then(() => {
            Toastify({
                text: "Link copied!",
                duration: 2000,
                close: true,
                gravity: "top",
                position: "center",
                backgroundColor: "#10b981",
            }).showToast();
        });
    }

    function shareToWhatsApp() {
        window.open(`https://wa.me/?text=${encodeURIComponent('Check out my digital business card: ' + currentCardUrl)}`, '_blank');
    }

    function shareToTelegram() {
        window.open(`https://t.me/share/url?url=${encodeURIComponent(currentCardUrl)}&text=${encodeURIComponent('Check out my digital business card')}`, '_blank');
    }

    function shareToLinkedIn() {
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentCardUrl)}`, '_blank');
    }

    function shareNative() {
        if (navigator.share) {
            navigator.share({
                title: currentCardTitle,
                text: 'Check out my digital business card',
                url: currentCardUrl
            }).catch(err => console.log('Share cancelled'));
        } else {
            copyLink();
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideShareModal();
    });
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
@endpush
