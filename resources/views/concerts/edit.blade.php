@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h1 class="text-center mb-4">Редактирование концерта</h1>

    <form action="{{ route('concerts.update', $concert->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Название концерта -->
        <div class="mb-3">
            <label for="title" class="form-label">Название концерта</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                   value="{{ old('title', $concert->title) }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Тип концерта -->
        <div class="mb-3">
            <label for="type" class="form-label">Тип концерта</label>
            <input type="text" name="type" id="type" class="form-control @error('type') is-invalid @enderror" 
                   value="{{ old('type', $concert->type) }}" required>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Краткое описание -->
        <div class="mb-3">
            <label for="description" class="form-label">Краткое описание</label>
            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $concert->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Полное описание -->
        <div class="mb-3">
            <label for="modal_description" class="form-label">Полное описание</label>
            <textarea name="modal_description" id="modal_description" class="form-control" rows="5">{{ old('modal_description', $concert->modal_description) }}</textarea>
        </div>

        <!-- Дата концерта -->
        <div class="mb-3">
            <label for="date" class="form-label">Дата концерта</label>
            <input type="date" class="form-control" id="date" name="date"
                   value="{{ old('date', \Carbon\Carbon::parse($concert->getRawOriginal('date'))->format('Y-m-d')) }}" required>
        </div>

        <!-- Изображение -->
        <div class="mb-3">
            <label for="image" class="form-label">Изображение (URL или файл)</label>
            <input type="text" name="image" id="image" class="form-control mb-2" value="{{ old('image', $concert->image) }}">
            <input type="file" name="image_file" class="form-control mt-2">
        </div>

        <!-- Кнопки -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('concerts.index') }}" class="btn btn-secondary">Отмена</a>
            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        </div>
    </form>
</div>
@endsection
