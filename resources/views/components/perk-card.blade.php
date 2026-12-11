@props([
    'perks',
    'accent' => null,
])

@php
    $byType = collect($perks)->sortBy('name')->groupBy('type');
    $summary = collect(\App\Models\Perk::SLOT_LIMITS)
        ->keys()
        ->filter(fn (string $type): bool => $byType->has($type))
        ->map(fn (string $type): string => $byType[$type]->count().' '.$type)
        ->join(' · ');
@endphp

<article {{ $attributes->class('kit-card kit-card--perks') }} @if ($accent) style="--kit-accent: {{ $accent }}" @endif>
    <div class="kit-card__head">
        <div>
            <span class="kit-card__eyebrow">Perks</span>
            <h3 class="kit-card__name">{{ $summary }}</h3>
        </div>
    </div>
    <ol class="perk-strip" aria-label="Equipped perks">
        <li class="perk-strip__cap" aria-hidden="true"><svg class="perk-strip__star" viewBox="0 0 24 24"><path d="M12 2l2.9 6.9 7.1.6-5.4 4.7 1.7 7.3L12 17.6l-6.3 3.9 1.7-7.3L2 9.5l7.1-.6z"/></svg></li>
        @foreach (\App\Models\Perk::SLOT_LIMITS as $type => $limit)
            @if (! $loop->first)
                <li class="perk-strip__divider" aria-hidden="true"></li>
            @endif
            @for ($slot = 0; $slot < $limit; $slot++)
                @php($perk = $byType->get($type)?->values()->get($slot))
                @if ($perk)
                    <li>
                        <span @class(['perk-badge', 'is-equipped', 'is-active' => $perk->isActive()])><img src="{{ $perk->iconUrl() }}" alt=""></span>
                        <span class="perk-strip__copy">
                            <strong>{{ $perk->name }}</strong>
                            <small class="perk-strip__type">{{ $type }}</small>
                            <small class="perk-strip__description">{{ $perk->description }}</small>
                        </span>
                    </li>
                @else
                    <li>
                        <span @class(['perk-badge', 'is-empty', 'is-active' => $type === \App\Models\Perk::ACTIVE])></span>
                        <span class="perk-strip__open">Empty {{ $type }} slot</span>
                    </li>
                @endif
            @endfor
        @endforeach
    </ol>
</article>
