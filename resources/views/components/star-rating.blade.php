@props(['rating' => 0, 'max' => 5, 'size' => 'md'])

@php
    $rating = round($rating * 2) / 2; // round to nearest 0.5
    $iconSize = $size === 'lg' ? '24px' : ($size === 'sm' ? '14px' : '18px');
@endphp

<div class="flex items-center gap-0.5" role="img" aria-label="Rating: {{ $rating }} out of {{ $max }}">
    @for ($i = 1; $i <= $max; $i++)
        @if ($i <= $rating)
            <span class="material-symbols-outlined icon-filled" style="font-size: {{ $iconSize }}; color: #F5A623;">star</span>
        @elseif ($i - 0.5 <= $rating)
            <span class="material-symbols-outlined" style="font-size: {{ $iconSize }}; color: #F5A623; font-variation-settings: 'FILL' 0.5;">star_half</span>
        @else
            <span class="material-symbols-outlined" style="font-size: {{ $iconSize }}; color: #e0c0af;">star</span>
        @endif
    @endfor
</div>
