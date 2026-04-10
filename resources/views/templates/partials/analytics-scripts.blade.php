<!-- Analytics Scripts -->
@if($features['hasFacebookPixel'] && $card->facebook_pixel_id)
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod.apply(n,arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $card->facebook_pixel_id }}');fbq('track','PageView');</script>
@endif
@if($features['hasGoogleAnalytics'] && $card->google_analytics_id)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $card->google_analytics_id }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $card->google_analytics_id }}');</script>
@endif
