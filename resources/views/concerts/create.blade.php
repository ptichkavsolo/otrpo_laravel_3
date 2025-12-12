@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h1 class="text-center mb-4">Добавить новый концерт</h1>

    <form action="{{ route('concerts.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf

        <!-- Название концерта -->
        <div class="mb-3">
            <label for="title" class="form-label">Название концерта</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            <div class="invalid-feedback">Пожалуйста, введите название концерта.</div>
        </div>

        <!-- Тип концерта -->
        <div class="mb-3">
            <label for="type" class="form-label">Тип концерта</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ old('type') }}" required>
            <div class="invalid-feedback">Пожалуйста, укажите тип концерта.</div>
        </div>

        <!-- Краткое описание -->
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea name="description" id="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
            <div class="invalid-feedback">Введите краткое описание концерта.</div>
        </div>

        <!-- Полное описание для модального окна -->
        <div class="mb-3">
          <label for="modal_description" class="form-label">Полное описание</label>
          <textarea name="modal_description" id="modal_description" class="form-control" rows="5">{{ old('modal_description') }}</textarea>
        </div>

        <!-- Дата концерта -->
        <div class="mb-3">
            <label for="date" class="form-label">Дата концерта</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ old('date') }}" required>
            <div class="invalid-feedback">Выберите дату концерта.</div>
        </div>

        <!-- Ссылка на изображение -->
        <div class="mb-3">
            <label for="image" class="form-label">Ссылка на изображение</label>
            <input type="url" name="image" id="image" class="form-control" value="{{ old('image') }}">
            <div class="invalid-feedback">Введите корректную ссылку на изображение.</div>
        </div>

        <button type="submit" class="btn btn-primary">Добавить концерт</button>
        <a href="{{ route('concerts.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>

<script>
// Bootstrap 5 форма валидация
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();
</script>
@endsection
