@extends('layouts.admin')
@section('content')

    <div class="container mt-5 w-25">
        <h2>Отклонение анкеты</h2>

        <div class="card mb-3">
            <div class="card-body pb-0">
                <p><strong>Пользователь:</strong> {{ $profile->user->name }}</p>
                <p><strong>ID анкеты:</strong> {{ $profile->id }}</p>
            </div>
        </div>

        <form method="POST" action="{{ url('/admin/profiles/'.$profile->id.'/reject') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Причина отклонения</label><br>

                <select id="reasonTemplate" class="form-select mb-2">
                    <option value="">Выбрать шаблон</option>
                    <option value="Нет фото">Нет фото</option>
                    <option value="Неподходящее фото">Неподходящее фото</option>
                    <option value="Фейковый профиль">Фейковый профиль</option>
                    <option value="Спам / реклама">Спам / реклама</option>
                    <option value="Пустая анкета">Пустая анкета</option>
                    <option value="Другое">Другое</option>
                </select>

                <textarea id="reasonField" name="reason" class="form-control"></textarea>

                @error('reason')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-danger">Отклонить</button>
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>

    <script>
        document.getElementById('reasonTemplate').addEventListener('change', function () {
            document.getElementById('reasonField').value = this.value;
        });
    </script>
@endsection
