@props(['url' => null, 'overlayColor' => 'rgba(30,58,138,0.7)'])

@if($url)
    <div class="absolute inset-0 overflow-hidden">
        @if(str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be'))
            @php
                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
                $youtubeId = $matches[1] ?? null;
            @endphp
            @if($youtubeId)
            <iframe 
                src="https://www.youtube.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}&controls=0&showinfo=0&rel=0" 
                class="absolute inset-0 w-full h-full object-cover"
                frameborder="0" 
                allow="autoplay; encrypted-media" 
                allowfullscreen>
            </iframe>
            @endif
        @else
            <video 
                class="absolute inset-0 w-full h-full object-cover"
                autoplay 
                muted 
                loop 
                playsinline>
                <source src="{{ $url }}" type="video/mp4">
            </video>
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 to-black/60"></div>
    </div>
@endif
