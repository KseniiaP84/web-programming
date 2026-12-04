@extends('lab-7.layouts.app')

@section('title', 'Додати заклад')

@section('content')
    <div class="mb-4">
        <h1>Додати новий заклад</h1>
        <p class="text-muted">
            Заповни інформацію про заклад та його доступність.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('lab7.places.store') }}" method="POST" novalidate>
                @csrf

                @include('lab-7.places._form', [
                    'buttonText' => 'Зберегти заклад'
                ])
            </form>
        </div>
    </div>
@endsection
