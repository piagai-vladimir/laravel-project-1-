<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создать пользователя</title>
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        .btn { padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .btn-back { background: #6c757d; }
    </style>
</head>
<body>

<h1>Создание нового пользователя</h1>

{{--вывод общих ошибок валидации, если они есть --}}
@if ($errors->any())
    <div style="color: red; margin-bottom: 20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{--форма отправляет POST-запрос на маршрут users.store --}}
<form action="{{ route('users.store') }}" method="POST">
    @csrf {{--обязательный токен безопасности --}}

    <div class="form-group">
        <label for="name">Имя:</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="password">Пароль:</label>
        <input type="password" name="password" id="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Подтверждение пароля:</label>
        {{--поле обязательно должно называться password_confirmation, так как в StoreUserRequest стоит правило 'confirmed' --}}
        <input type="password" name="password_confirmation" id="password_confirmation" required>
    </div>

    <button type="submit" class="btn">Сохранить</button>
    <a href="{{ route('users.index') }}" class="btn btn-back">Отмена</a>
</form>

</body>
</html>
