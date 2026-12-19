{{-- Decorative snow over the whole site. Hidden by CSS when the visitor prefers reduced motion. --}}
<div class="fr-snow" aria-hidden="true">
    @for ($i = 0; $i < 40; $i++)
        @php($size = mt_rand(25, 50) / 10)
        <span class="fr-flake" style="left: {{ mt_rand(0, 1000) / 10 }}%; width: {{ $size }}px; height: {{ $size }}px; animation-duration: {{ mt_rand(90, 200) / 10 }}s; animation-delay: -{{ mt_rand(0, 200) / 10 }}s; opacity: {{ mt_rand(55, 100) / 100 }};"></span>
    @endfor
</div>
