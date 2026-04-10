<!-- Social Links -->
@if($card->socialLinks->count() > 0)
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
    <h3 class="text-sm font-semibold text-gray-400 mb-3 uppercase tracking-wider">Connect With Me</h3>
    <div class="flex flex-wrap gap-3">
        @foreach($card->socialLinks as $link)
        <a href="{{ $link->url }}" target="_blank" class="btn-tap flex items-center justify-center w-12 h-12 rounded-xl transition-all hover:scale-110" style="background-color:color-mix(in srgb, var(--primary) 10%, white)">
            <i class="{{ $link->platform_icon }} text-lg" style="color:var(--primary)"></i>
        </a>
        @endforeach
    </div>
</div>
@endif
