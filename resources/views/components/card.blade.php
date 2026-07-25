@props([
    'icon' => null,
    'title' => null,
    'subtitle' => null,
    'badge' => null,
    'borderColor' => null,
])

<div {{ $attributes->merge(['class' => 'demo-card' . ($borderColor ? ' border-bottom: 4px solid ' . $borderColor : '')]) }}>
    @if($icon)
        <div class="icon" style="font-size: 2rem;">{!! $icon !!}</div>
    @endif

    @if($title)
        <h3>{{ $title }}</h3>
    @endif

    @if($subtitle)
        <p>{{ $subtitle }}</p>
    @endif

    @if($badge)
        <span class="badge">{{ $badge }}</span>
    @endif

    {{ $slot }}
</div>