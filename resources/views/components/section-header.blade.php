@props([
    'label' => null,
    'title' => null,
    'subtitle' => null,
    'centered' => true,
])

<div class="{{ $centered ? 'text-center' : '' }} mb-3">
    @if($label)
        <span class="section-label">{{ $label }}</span>
    @endif

    @if($title)
        <h2>{{ $title }}</h2>
    @endif

    @if($subtitle)
        <p class="section-subtitle">{{ $subtitle }}</p>
    @endif
</div>