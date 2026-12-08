<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Студенты</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; border: 1px solid #333; background: #eee; color: #000; border-radius: 3px; cursor: pointer;}
        .btn-primary { background: #007bff; color: white; border-color: #0056b3; }
        .btn-danger { background: #dc3545; color: white; border-color: #a71d2a; }
        .alert { color: green; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
<h1>Список студентов</h1>

@if (session('status'))
    <div class="alert">{{ session('status') }}</div>
@endif

<p><a href="{{ route('students.create') }}" class="btn btn-primary">Добавить студента</a></p>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>ФИО</th>
        <th>Email</th>
        <th>Дата рождения</th>
        <th>Статус</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->last_name }} {{ $student->first_name }} {{ $student->middle_name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->birth_date ?? '—' }}</td>
            <td>{{ $student->is_active ? 'Активен' : 'Неактивен' }}</td>
            <td>
                <a href="{{ route('students.edit', $student) }}" class="btn">Редактировать</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить студента?')">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" style="text-align: center;">Студентов пока нет.</td></tr>
    @endforelse
    </tbody>
</table>
<div style="margin-top: 20px;">{{ $students->links() }}</div>
</body>
</html>
