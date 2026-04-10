@php
$settings = \App\Models\AdSetting::getSettings();
@endphp

@if($settings->ads_enabled && $settings->adsense_publisher_id)
<!-- Google AdSense Auto Ads Script -->
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $settings->adsense_publisher_id }}"
     crossorigin="anonymous"></script>
@endif

@if($settings->ads_enabled)
<div class="google-ad-container my-6" data-slot="{{ $slot ?? '' }}">
    @if($settings->adsense_publisher_id)
    <ins class="adsbygoogle"
         style="display:block; width:100%; min-height:{{ $height ?? '100px' }};"
         data-ad-client="{{ $settings->adsense_publisher_id }}"
         data-ad-slot="{{ $slot ?? '' }}"
         data-ad-format="{{ $format ?? 'auto' }}"
         data-full-width-responsive="true"></ins>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
    @else
    <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-6 text-center border-2 border-dashed border-gray-300 dark:border-gray-600">
        <p class="text-gray-500 dark:text-gray-400 text-sm">
            <i class="fas fa-ad mr-1"></i> Ad Space - Configure AdSense in Admin Panel
        </p>
    </div>
    @endif
</div>
@endif
