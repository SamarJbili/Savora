@props(['icon', 'label', 'value', 'color' => 'green'])
<div class="stat-card">
    <div class="ico ico-{{ $color }}"><i class="fa-solid {{ $icon }}"></i></div>
    <div><div class="value">{{ number_format($value) }}</div><div class="label">{{ $label }}</div></div>
</div>
