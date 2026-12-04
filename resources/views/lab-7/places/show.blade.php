@extends('lab-7.layouts.app')

@section('title', $place->name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('lab7.places.index') }}" class="btn btn-outline-secondary btn-sm">
            ← Назад до каталогу
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-secondary mb-2">
                        {{ $place->category->name }}
                    </span>

                    <h1>{{ $place->name }}</h1>
                </div>

                <span class="badge bg-info text-dark">
                    {{ $place->status }}
                </span>
            </div>

            <h5>Адреса</h5>
            <p>{{ $place->city }}, {{ $place->address }}</p>

            <h5>Опис доступності</h5>
            <p>{{ $place->accessibility_description }}</p>

            <h5>Особливості доступності</h5>

            @if ($place->accessibilityFeatures->isNotEmpty())
                <ul>
                    @foreach ($place->accessibilityFeatures as $feature)
                        <li>
                            <strong>{{ $feature->name }}</strong>

                            @if ($feature->pivot->is_available)
                                <span class="badge bg-success">Наявна</span>
                            @else
                                <span class="badge bg-danger">Відсутня</span>
                            @endif

                            @if ($feature->pivot->details)
                                <p class="text-muted mb-1">
                                    {{ $feature->pivot->details }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Інформація про особливості доступності відсутня.</p>
            @endif

            <hr>

            <p class="text-muted">
                Додав: {{ $place->user->name }}
            </p>

            <div class="d-flex gap-2">
                <a href="{{ route('lab7.places.edit', $place) }}"
                   class="btn btn-primary">
                    Редагувати
                </a>

                <form action="{{ route('lab7.places.destroy', $place) }}"
                      method="POST"
                      onsubmit="return confirm('Видалити цей заклад?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">
                        Видалити
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection