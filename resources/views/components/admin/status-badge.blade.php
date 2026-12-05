@props(['status'])
<span {{ $attributes->merge(['class' => 'badge-soft badge-'.$status]) }} data-status-badge>{{ $status }}</span>
