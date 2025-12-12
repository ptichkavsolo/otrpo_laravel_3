@extends('layouts.app')

@section('content')
<div class="container my-4">

    <!-- Заголовок и кнопка "Добавить" -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Афиша концертов</h1>
        <a href="{{ route('concerts.create') }}" class="btn btn-success">Добавить концерт</a>
    </div>

    <div class="row g-4">
        @foreach($concerts as $concert)
            <div class="col-12 col-sm-6 col-lg-4 d-flex">
                <!-- Ссылка на show -->
                <a href="{{ route('concerts.show', $concert->id) }}" class="card concert-card h-100 text-decoration-none text-dark">
                    <img src="{{ $concert->image }}" class="card-img-top" alt="{{ $concert->title }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-light mb-2">{{ $concert->type }}</span>
                        <h5 class="card-title">{{ $concert->title }}</h5>
                        <p class="card-text flex-grow-1">{{ $concert->description }}</p>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
