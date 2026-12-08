<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр студента</title>
    <style>
        .card { border: 1px solid #ccc; padding: 20px; width: 400px; border-radius: 5px; }
        .row { margin-bottom: 10px; }
        .label { font-weight: bold; }
    </style>
</head>
<body>
<h1>Информация о студенте</h1>

<div class="card">
    <div class="row">
        <span class="label">ID:</span> {{ $student->id }}
    </div>
    <div class="row">
        <span class="label">ФИО:</span>
        {{ $student->last_name }} {{ $student->first_name }} {{ $student->middle_name }}
    </div>
    <div class="row">
        <span class="label">Email:</span> {{ $student->email }}
    </div>
    <div class="row">
        <span class="label">Дата рождения:</span> {{ $student->birth_date ?? 'Не указана' }}
    </div>
    <div class="row">
        <span class="label">Статус:</span>
        {{ $student->is_active ? 'Активен' : 'Неактивен' }}
    </div>
    {{--если я настроил связь belongsTo в модели Student, можно вывести название группы --}}
    <div class="row">
        <span class="label">ID Группы:</span> {{ $student->group_id }}
    </div>
</div>

<p>
    <a href="{{ route('students.edit', $student) }}">Редактировать</a> |
    <a href="{{ route('students.index') }}">Назад к списку</a>
</p>
</body>
</html>
