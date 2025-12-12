@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card mx-auto" style="max-width: 1000px;">
        <div class="row g-0">
            <!-- Изображение концерта -->
            <div class="col-md-5">
                <img src="{{ $concert->image }}" 
                     class="img-fluid rounded-start" 
                     alt="{{ $concert->title }}" 
                     style="height: 500px; width: 100%; object-fit: cover;">
            </div>

            <!-- Контент -->
            <div class="col-md-7">
                <div class="card-body">
                    <h2 class="card-title">{{ $concert->title }}</h2>
                    <p><strong>Тип:</strong> {{ $concert->type }}</p>
                    <p><strong>Дата:</strong> {{ $concert->date }}</p>
                    <p>{{ $concert->modal_description ?? $concert->description }}</p>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('concerts.edit', $concert->id) }}" class="btn btn-warning">
                            Редактировать
                        </a>
                        <a href="{{ route('concerts.index') }}" class="btn btn-secondary">
                            Назад к афише
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
