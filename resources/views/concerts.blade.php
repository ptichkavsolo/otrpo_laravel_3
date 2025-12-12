@extends('layouts.app')

@section('title', 'Афиша концертов')

@section('content')
<h1 class="page-title text-center mb-4">Афиша концертов</h1>

<div class="row g-4 justify-content-start">
    @foreach($concerts as $concert)
        <div class="col-12 col-sm-6 col-lg-4 d-flex">
            <div class="card concert-card h-100">
                <div class="card-img-wrapper">
                    <img src="{{ $concert->image }}" alt="{{ $concert->title }}">
                </div>
                <div class="movie-type badge">{{ $concert->type }}</div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $concert->title }}</h5>
                    <p class="card-text flex-grow-1">{{ $concert->description }}</p>
                    <button type="button" class="btn btn-outline-primary mt-auto" data-bs-toggle="modal" data-bs-target="#modal{{ $concert->id }}">Подробнее</button>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modal{{ $concert->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">{{ $concert->title }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <img src="{{ $concert->image }}" class="img-fluid rounded mb-3" alt="{{ $concert->title }}">
                        <p>{{ $concert->modal_description }}</p>
                        <p><strong>Дата:</strong> {{ \Carbon\Carbon::parse($concert->date)->format('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
