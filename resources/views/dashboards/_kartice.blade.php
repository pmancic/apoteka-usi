<div class="text-center mb-4">
    <h1 class="h3 fw-bold mb-1">Zdravo, {{ auth()->user()->ime }}</h1>
    <p class="text-muted small mb-0">{{ auth()->user()->ulogaLabel() }}</p>
</div>

@php
    $kartice = [
        'porudzbina' => ['label' => 'Poručivanje', 'icon' => 'bi-bag-plus', 'bg' => '#bbf7d0', 'border' => '#86efac', 'text' => '#14532d'],
        'prijem' => ['label' => 'Prijem robe', 'icon' => 'bi-arrow-down-circle', 'bg' => '#fef08a', 'border' => '#fde047', 'text' => '#713f12'],
        'prodaja' => ['label' => 'Prodaja', 'icon' => 'bi-cart-check', 'bg' => '#bfdbfe', 'border' => '#93c5fd', 'text' => '#1e3a8a'],
        'rashod' => ['label' => 'Rashod', 'icon' => 'bi-dash-circle', 'bg' => '#fecaca', 'border' => '#fca5a5', 'text' => '#7f1d1d'],
    ];
    $dozvoljeno = auth()->user()->dozvoljeniTipoviTransakcija();
@endphp

<div class="mx-auto mb-5" style="max-width: 480px;">
    <div class="row g-3 justify-content-center">
        @foreach ($kartice as $tip => $kartica)
            @if (in_array($tip, $dozvoljeno, true))
                <div class="col-6">
                    <a href="{{ route('transakcijas.create', ['tip' => $tip]) }}"
                       class="d-flex flex-column align-items-center justify-content-center text-decoration-none fw-bold rounded-3 shadow-sm hover-card text-center p-3"
                       style="height: 135px; background-color: {{ $kartica['bg'] }}; border: 1px solid {{ $kartica['border'] }}; color: {{ $kartica['text'] }};">
                        <i class="bi {{ $kartica['icon'] }} fs-3 mb-2"></i>
                        <span>{{ $kartica['label'] }}</span>
                    </a>
                </div>
            @endif
        @endforeach
    </div>
</div>
