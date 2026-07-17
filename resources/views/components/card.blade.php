@props(['title', 'icon' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'report-card']) }}>
    <div class="report-card__header">
        <h3>
            @if($icon)
                <span class="card-icon" style="margin-right: 8px;">{{ $icon }}</span>
            @endif
            {{ $title }}
        </h3>
        @if($description)
            <p class="card-description" style="color: var(--muted); font-size: 0.9rem; margin-top: 4px; line-height: 1.5;">{{ $description }}</p>
        @endif
    </div>

    <div class="report-card__body">
        {{ $slot }}
    </div>
</div>
