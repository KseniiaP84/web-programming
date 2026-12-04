@extends('lab-7.layouts.app')

@section('title', 'Редагувати заклад')

@section('content')
    <div class="mb-4">
        <h1>Редагувати заклад</h1>
        <p class="text-muted">
            Внеси необхідні зміни до інформації про заклад.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('lab7.places.update', $place) }}" method="POST">
                @csrf
                @method('PUT')

                @include('lab-7.places._form', [
                    'place' => $place,
                    'buttonText' => 'Зберегти зміни'
                ])
            </form>
        </div>
    </div>
@endsection