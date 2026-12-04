@extends('lab-7.layouts.app')

@section('title', 'Каталог закладів')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Каталог доступних закладів</h1>
            <p class="text-muted">Переглядай заклади та інформацію про їхню доступність.</p>
        </div>

        @auth
    @can('create', App\Models\Place::class)
        <a href="{{ route('lab7.places.create') }}" class="btn btn-primary">
            + Додати заклад
        </a>
    @endcan
@endauth
    </div>

    @if ($places->isEmpty())
        <div class="alert alert-info">
            Закладів поки немає.
        </div>
    @else
        <div class="row g-4">
            @foreach ($places as $place)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <span class="badge bg-secondary mb-2">
                                {{ $place->category->name }}
                            </span>

                            <h5 class="card-title">{{ $place->name }}</h5>

                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt"></i>
                                {{ $place->city }}, {{ $place->address }}
                            </p>

                            <p class="card-text">
                                {{ Str::limit($place->accessibility_description, 120) }}
                            </p>

                            <p class="small text-muted">
                                Додав: {{ $place->user->name }}
                            </p>

                            <a href="{{ route('lab7.places.show', $place) }}"
                               class="btn btn-outline-primary btn-sm">
                                Детальніше
                            </a>

                            @can('update', $place)
    <a href="{{ route('lab7.places.edit', $place) }}"
       class="btn btn-outline-secondary btn-sm">
        Редагувати
    </a>
@endcan

@can('delete', $place)
    <form action="{{ route('lab7.places.destroy', $place) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('Дійсно видалити заклад?');">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-outline-danger btn-sm">
            Видалити
        </button>
    </form>
@endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $places->links() }}
        </div>
    @endif
@endsection