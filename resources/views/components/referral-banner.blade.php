<div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-full" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-full"
     x-init="localStorage.getItem('referralBannerDismissed') && (show = false)"
     class="sticky top-0 z-[60] bg-gradient-to-r from-primary-600 via-accent-600 to-primary-600 dark:from-primary-700 dark:via-accent-700 dark:to-primary-700 text-white overflow-hidden"
     style="background-size: 200% 100%; animation: gradient-shift 8s ease infinite;">
    <style>
        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
    </style>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-2.5 px-4">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <div class="shrink-0">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-gift text-sm"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 min-w-0 flex-1">
                    @if($offer->banner_image)
                    <img src="{{ Storage::url($offer->banner_image) }}" alt="" class="h-8 w-8 rounded object-cover hidden sm:block">
                    @endif
                    <div class="min-w-0">
                        <p class="text-sm font-semibold truncate">
                            {{ $offer->title }}
                        </p>
                        @if($offer->description)
                        <p class="text-xs text-white/80 truncate hidden sm:block">
                            {{ $offer->description }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-3 ms-4">
                <a href="{{ $offer->button_url }}"
                   class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-white text-primary-600 text-xs font-bold rounded-lg hover:bg-white/90 transition-all duration-200 shadow-sm hover:shadow-md whitespace-nowrap">
                    {{ $offer->button_text ?: 'Learn More' }}
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
                <button @click="show = false; localStorage.setItem('referralBannerDismissed', 'true')"
                        class="shrink-0 p-1 rounded-full hover:bg-white/20 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-white/50"
                        aria-label="Dismiss">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></svg>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
