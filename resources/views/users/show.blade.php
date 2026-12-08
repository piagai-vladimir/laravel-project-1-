<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр пользователя</title>
    <style>
        .card { border: 1px solid #ccc; padding: 20px; width: 400px; border-radius: 5px; }
        .row { margin-bottom: 10px; }
        .label { font-weight: bold; }
    </style>
</head>
<body>
<h1>Информация о пользователе</h1>

<div class="card">
    <div class="row">
        <span class="label">ID:</span> {{ $user->id }}
    </div>
    <div class="row">
        <span class="label">Имя:</span> {{ $user->name }}
    </div>
    <div class="row">
        <span class="label">Email:</span> {{ $user->email }}
    </div>
    <div class="row">
        <span class="label">Дата регистрации:</span> {{ $user->created_at }}
    </div>
</div>

<p>
    <a href="{{ route('users.edit', $user) }}">Редактировать</a> |
    <a href="{{ route('users.index') }}">Назад к списку</a>
</p>
</body>
</html>
