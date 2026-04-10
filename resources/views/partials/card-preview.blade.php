@php
    $template = $card->template ?? 'modern';
    $primaryColor = $card->theme['primary_color'] ?? '#4f46e5';
    $secondaryColor = $card->theme['secondary_color'] ?? '#7c3aed';
    $bgColor = $card->theme['background_color'] ?? '#ffffff';
    $textColor = $card->theme['text_color'] ?? '#1f2937';
@endphp

@switch($template)
    {{-- MODERN TEMPLATE --}}
    @case('modern')
    <div class="max-w-sm mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 px-5 pt-8 pb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-x-10 -translate-y-10"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full translate-x-8 translate-y-8"></div>
            <div class="relative text-center">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-2xl mx-auto border-4 border-white/40 shadow-lg object-cover">
                <h3 class="text-lg font-bold text-white mt-3">{{ $card->full_name }}</h3>
                @if($card->designation)<p class="text-white/80 text-sm font-medium">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>
        <div class="px-4 -mt-8 relative z-10">
            <div class="flex gap-2 justify-center mb-4">
                @if($card->phone)<div class="w-10 h-10 bg-white rounded-xl shadow flex items-center justify-center"><i class="fas fa-phone text-green-500 text-sm"></i></div>@endif
                @if($card->whatsapp)<div class="w-10 h-10 bg-green-500 rounded-xl shadow flex items-center justify-center"><i class="fab fa-whatsapp text-white text-sm"></i></div>@endif
                @if($card->email)<div class="w-10 h-10 bg-blue-500 rounded-xl shadow flex items-center justify-center"><i class="fas fa-envelope text-white text-sm"></i></div>@endif
                @if($card->website)<div class="w-10 h-10 bg-purple-500 rounded-xl shadow flex items-center justify-center"><i class="fas fa-globe text-white text-sm"></i></div>@endif
            </div>
        </div>
        <div class="px-4 pb-4 space-y-3">
            @if($card->socialLinks->count() > 0)
            <div class="flex flex-wrap gap-2 justify-center">
                @foreach($card->socialLinks as $link)
                <div class="w-9 h-9 bg-indigo-100 rounded-lg flex items-center justify-center"><i class="fab fa-{{ $link->platform }} text-indigo-600 text-sm"></i></div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @break

    {{-- DARK TEMPLATE --}}
    @case('dark')
    <div class="max-w-sm mx-auto bg-gray-900 shadow-xl rounded-2xl overflow-hidden border border-gray-700">
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 px-5 pt-8 pb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/20 rounded-full -translate-x-12 -translate-y-12"></div>
            <div class="absolute bottom-0 left-0 w-20 h-20 bg-purple-500/20 rounded-full translate-x-10 translate-y-10"></div>
            <div class="relative text-center">
                <div class="w-28 h-28 mx-auto rounded-full border-4 border-indigo-500 p-1">
                    <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-full h-full rounded-full object-cover">
                </div>
                <h3 class="text-xl font-bold text-white mt-4">{{ $card->full_name }}</h3>
                @if($card->designation)<p class="text-indigo-400 text-sm font-medium">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-gray-400 text-xs mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>
        <div class="px-4 pb-4 space-y-3">
            @if($card->phone || $card->email)
            <div class="flex gap-2 justify-center">
                @if($card->phone)<a class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center"><i class="fas fa-phone text-white text-sm"></i></a>@endif
                @if($card->whatsapp)<a class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center"><i class="fab fa-whatsapp text-white text-sm"></i></a>@endif
                @if($card->email)<a class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center"><i class="fas fa-envelope text-white text-sm"></i></a>@endif
                @if($card->website)<a class="w-10 h-10 bg-purple-600 rounded-xl flex items-center justify-center"><i class="fas fa-globe text-white text-sm"></i></a>@endif
            </div>
            @endif
            @if($card->socialLinks->count() > 0)
            <div class="flex gap-2 justify-center">
                @foreach($card->socialLinks as $link)
                <div class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center"><i class="fab fa-{{ $link->platform }} text-gray-300 text-sm"></i></div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @break

    {{-- MINIMAL TEMPLATE --}}
    @case('minimal')
    <div class="max-w-sm mx-auto bg-white shadow-lg rounded-2xl overflow-hidden">
        <div class="px-6 pt-8 pb-6 text-center border-b border-gray-100">
            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-20 h-20 rounded-full mx-auto border-2 border-gray-200 object-cover">
            <h3 class="text-lg font-semibold text-gray-900 mt-3">{{ $card->full_name }}</h3>
            @if($card->designation)<p class="text-gray-500 text-sm">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-gray-400 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
        <div class="px-6 py-4">
            <div class="flex justify-center gap-3">
                @if($card->phone)<div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center"><i class="fas fa-phone text-gray-600 text-sm"></i></div>@endif
                @if($card->whatsapp)<div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center"><i class="fab fa-whatsapp text-gray-600 text-sm"></i></div>@endif
                @if($card->email)<div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center"><i class="fas fa-envelope text-gray-600 text-sm"></i></div>@endif
            </div>
        </div>
    </div>
    @break

    {{-- CORPORATE TEMPLATE --}}
    @case('corporate')
    <div class="max-w-sm mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border-t-4 border-blue-600">
        <div class="px-5 pt-6 pb-4">
            <div class="flex items-center gap-4">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-16 h-16 rounded-xl border-2 border-gray-200 object-cover">
                <div>
                    <h3 class="text-base font-bold text-gray-900">{{ $card->full_name }}</h3>
                    @if($card->designation)<p class="text-blue-600 text-sm">{{ $card->designation }}</p>@endif
                    @if($card->company_name)<p class="text-gray-500 text-xs">{{ $card->company_name }}</p>@endif
                </div>
            </div>
        </div>
        <div class="px-5 py-4 bg-gray-50">
            <div class="flex gap-2">
                @if($card->phone)<div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-phone text-blue-600 text-xs"></i></div>@endif
                @if($card->whatsapp)<div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center"><i class="fab fa-whatsapp text-green-600 text-xs"></i></div>@endif
                @if($card->email)<div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center"><i class="fas fa-envelope text-red-600 text-xs"></i></div>@endif
            </div>
        </div>
    </div>
    @break

    {{-- TECH TEMPLATE --}}
    @case('tech')
    <div class="max-w-sm mx-auto bg-gradient-to-br from-gray-900 via-blue-900 to-gray-900 shadow-2xl rounded-2xl overflow-hidden">
        <div class="px-6 pt-10 pb-8 relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500"></div>
            <div class="text-center">
                <div class="w-24 h-24 mx-auto rounded-2xl border-2 border-cyan-400 p-1 rotate-45">
                    <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-full h-full rounded-xl object-cover -rotate-45">
                </div>
                <h3 class="text-lg font-bold text-white mt-4">{{ $card->full_name }}</h3>
                @if($card->designation)<p class="text-cyan-400 text-sm">{{ $card->designation }}</p>@endif
            </div>
        </div>
        <div class="px-6 pb-6">
            <div class="flex justify-center gap-3">
                @if($card->phone)<a class="w-11 h-11 bg-cyan-500/20 rounded-xl flex items-center justify-center border border-cyan-500/50"><i class="fas fa-phone text-cyan-400"></i></a>@endif
                @if($card->whatsapp)<a class="w-11 h-11 bg-green-500/20 rounded-xl flex items-center justify-center border border-green-500/50"><i class="fab fa-whatsapp text-green-400"></i></a>@endif
                @if($card->email)<a class="w-11 h-11 bg-blue-500/20 rounded-xl flex items-center justify-center border border-blue-500/50"><i class="fas fa-envelope text-blue-400"></i></a>@endif
            </div>
        </div>
    </div>
    @break

    {{-- LUXURY TEMPLATE --}}
    @case('luxury')
    <div class="max-w-sm mx-auto bg-gradient-to-br from-yellow-50 to-amber-100 shadow-xl rounded-2xl overflow-hidden border border-amber-200">
        <div class="px-6 pt-8 pb-6 text-center bg-gradient-to-b from-amber-100 to-yellow-50">
            <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-full mx-auto border-4 border-amber-400 shadow-lg object-cover">
            <h3 class="text-xl font-bold text-amber-900 mt-3">{{ $card->full_name }}</h3>
            @if($card->designation)<p class="text-amber-700 text-sm">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-amber-600 text-xs mt-1">{{ $card->company_name }}</p>@endif
        </div>
        <div class="px-6 py-4">
            <div class="flex justify-center gap-3">
                @if($card->phone)<div class="w-11 h-11 bg-amber-500 rounded-xl flex items-center justify-center shadow"><i class="fas fa-phone text-white"></i></div>@endif
                @if($card->email)<div class="w-11 h-11 bg-amber-600 rounded-xl flex items-center justify-center shadow"><i class="fas fa-envelope text-white"></i></div>@endif
            </div>
        </div>
    </div>
    @break

    {{-- CREATIVE TEMPLATE --}}
    @case('creative')
    <div class="max-w-sm mx-auto bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 px-5 pt-6 pb-20 relative">
            <div class="absolute -bottom-12 left-1/2 -translate-x-1/2">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-28 h-28 rounded-full border-6 border-white shadow-xl object-cover">
            </div>
        </div>
        <div class="pt-16 px-5 pb-5 text-center">
            <h3 class="text-xl font-bold text-gray-900">{{ $card->full_name }}</h3>
            @if($card->designation)<p class="text-purple-600 text-sm">{{ $card->designation }}</p>@endif
            @if($card->company_name)<p class="text-gray-500 text-xs mt-1">{{ $card->company_name }}</p>@endif
            <div class="flex justify-center gap-2 mt-4">
                @if($card->phone)<a class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center"><i class="fas fa-phone text-pink-600"></i></a>@endif
                @if($card->whatsapp)<a class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center"><i class="fab fa-whatsapp text-green-600"></i></a>@endif
                @if($card->email)<a class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center"><i class="fas fa-envelope text-blue-600"></i></a>@endif
            </div>
        </div>
    </div>
    @break

    {{-- MEDICAL TEMPLATE --}}
    @case('medical')
    <div class="max-w-sm mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-teal-100">
        <div class="bg-gradient-to-r from-teal-500 to-cyan-500 px-5 pt-6 pb-16 text-center relative">
            <div class="absolute -bottom-10 left-1/2 -translate-x-1/2">
                <div class="w-24 h-24 rounded-full bg-white p-1 shadow-lg">
                    <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-full h-full rounded-full object-cover">
                </div>
            </div>
        </div>
        <div class="pt-14 px-5 pb-5 text-center">
            <h3 class="text-lg font-bold text-gray-900">{{ $card->full_name }}</h3>
            @if($card->designation)<p class="text-teal-600 text-sm">{{ $card->designation }}</p>@endif
            <div class="flex justify-center gap-3 mt-4">
                @if($card->phone)<div class="w-11 h-11 bg-teal-500 rounded-xl flex items-center justify-center"><i class="fas fa-phone text-white"></i></div>@endif
                @if($card->email)<div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center"><i class="fas fa-envelope text-white"></i></div>@endif
            </div>
        </div>
    </div>
    @break

    {{-- FITNESS TEMPLATE --}}
    @case('fitness')
    <div class="max-w-sm mx-auto bg-gradient-to-b from-gray-900 to-black shadow-2xl rounded-2xl overflow-hidden">
        <div class="px-6 pt-10 pb-8 bg-gradient-to-b from-orange-600 to-red-600 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
            <div class="relative text-center">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-full mx-auto border-4 border-white shadow-xl object-cover">
                <h3 class="text-xl font-black text-white mt-3 uppercase tracking-wider">{{ $card->full_name }}</h3>
                @if($card->designation)<p class="text-white/80 text-sm">{{ $card->designation }}</p>@endif
            </div>
        </div>
        <div class="px-6 py-6">
            <div class="flex justify-center gap-3">
                @if($card->phone)<a class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center font-bold"><i class="fas fa-phone text-white"></i></a>@endif
                @if($card->whatsapp)<a class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center"><i class="fab fa-whatsapp text-white text-lg"></i></a>@endif
            </div>
        </div>
    </div>
    @break

    {{-- DEFAULT TEMPLATE --}}
    @default
    <div class="max-w-sm mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 px-5 pt-8 pb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-x-10 -translate-y-10"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full translate-x-8 translate-y-8"></div>
            <div class="relative text-center">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-2xl mx-auto border-4 border-white/40 shadow-lg object-cover">
                <h3 class="text-lg font-bold text-white mt-3">{{ $card->full_name }}</h3>
                @if($card->designation)<p class="text-white/80 text-sm font-medium">{{ $card->designation }}</p>@endif
                @if($card->company_name)<p class="text-white/60 text-xs mt-1">{{ $card->company_name }}</p>@endif
            </div>
        </div>
        <div class="px-4 -mt-8 relative z-10">
            <div class="flex gap-2 justify-center mb-4">
                @if($card->phone)<div class="w-10 h-10 bg-white rounded-xl shadow flex items-center justify-center"><i class="fas fa-phone text-green-500 text-sm"></i></div>@endif
                @if($card->whatsapp)<div class="w-10 h-10 bg-green-500 rounded-xl shadow flex items-center justify-center"><i class="fab fa-whatsapp text-white text-sm"></i></div>@endif
                @if($card->email)<div class="w-10 h-10 bg-blue-500 rounded-xl shadow flex items-center justify-center"><i class="fas fa-envelope text-white text-sm"></i></div>@endif
                @if($card->website)<div class="w-10 h-10 bg-purple-500 rounded-xl shadow flex items-center justify-center"><i class="fas fa-globe text-white text-sm"></i></div>@endif
            </div>
        </div>
        @if($card->socialLinks->count() > 0)
        <div class="px-4 pb-4">
            <div class="flex flex-wrap gap-2 justify-center">
                @foreach($card->socialLinks as $link)
                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center"><i class="fab fa-{{ $link->platform }} text-indigo-600 text-xs"></i></div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endswitch
