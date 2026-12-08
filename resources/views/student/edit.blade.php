<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать студента</title>
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="date"], select { width: 300px; padding: 8px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
<h1>Редактирование: {{ $student->last_name }} {{ $student->first_name }}</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 20px;">
        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
@endif

<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf
    @method('PUT') {{--обязательно для обновления --}}

    <div class="form-group">
        <label>Фамилия:</label>
        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" required>
    </div>

    <div class="form-group">
        <label>Имя:</label>
        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
    </div>

    <div class="form-group">
        <label>Отчество:</label>
        <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}">
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
    </div>

    <div class="form-group">
        <label>Дата рождения:</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}">
    </div>

    <div class="form-group">
        <label>Группа:</label>
        <select name="group_id" required>
            <option value="">-- Выберите группу --</option>
            @foreach ($groups as $group)
                {{--выделяю ту группу, в которой сейчас состоит студент --}}
                <option value="{{ $group->id }}" {{ old('group_id', $student->group_id) == $group->id ? 'selected' : '' }}>
                    {{ $group->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $student->is_active) ? 'checked' : '' }}>
            Активен
        </label>
    </div>

    <button type="submit" style="padding:10px 15px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;">Обновить</button>
    <a href="{{ route('students.index') }}">Отмена</a>
</form>
</body>
</html>
