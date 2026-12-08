<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить студента</title>
</head>
<body>
<h1>Добавление студента</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <p>
        <label>Фамилия:</label><br>
        <input type="text" name="last_name" value="{{ old('last_name') }}" required>
    </p>
    <p>
        <label>Имя:</label><br>
        <input type="text" name="first_name" value="{{ old('first_name') }}" required>
    </p>
    <p>
        <label>Отчество:</label><br>
        <input type="text" name="middle_name" value="{{ old('middle_name') }}">
    </p>
    <p>
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </p>
    <p>
        <label>Дата рождения:</label><br>
        <input type="date" name="birth_date" value="{{ old('birth_date') }}">
    </p>
    <p>
        <label>
            <input type="checkbox" name="is_active" value="1" checked> Активен
        </label>
    </p>
    <p>
        <label>Группа:</label><br>
        <select name="group_id" required>
            <option value="">-- Выберите группу --</option>
            @foreach ($groups as $group)
                <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                    {{ $group->name }}
                </option>
            @endforeach
        </select>
    @error('group_id') <div style="color:red;">{{ $message }}</div> @enderror
    </p>
    <button type="submit">Сохранить</button>
    <a href="{{ route('students.index') }}">Отмена</a>
</form>
</body>
</html>
