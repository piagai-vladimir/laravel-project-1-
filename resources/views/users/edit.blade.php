<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать пользователя</title>
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .btn { padding: 10px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .btn-back { background: #6c757d; }
        .hint { font-size: 12px; color: #666; }
    </style>
</head>
<body>

<h1>Редактирование: {{ $user->name }}</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{--внимание: метод формы POST, но мы используем директиву @method('PUT') --}}
<form action="{{ route('users.update', $user) }}" method="POST">
    @csrf
    @method('PUT') {{-- Laravel поймет, что это PUT-запрос, и направит в метод update --}}

    <div class="form-group">
        <label for="name">Имя:</label>
        {{-- old() проверяет ошибки, если их нет — выводит данные из БД ($user->name) --}}
        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="password">Новый пароль:</label>
        <input type="password" name="password" id="password">
        <div class="hint">Оставьте пустым, если не хотите менять пароль.</div>
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Подтверждение пароля:</label>
        <input type="password" name="password_confirmation" id="password_confirmation">
    </div>

    <button type="submit" class="btn">Обновить</button>
    <a href="{{ route('users.index') }}" class="btn btn-back">Отмена</a>
</form>

</body>
</html>
