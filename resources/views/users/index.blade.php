<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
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

<h1>Список пользователей</h1>

{{--вывод сообщения об успешном действии (например, после удаления) --}}
@if (session('status'))
    <div class="alert">
        {{ session('status') }}
    </div>
@endif

<p>
    <a href="{{ route('users.create') }}" class="btn btn-primary">Создать пользователя</a>
</p>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Email</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody>
    {{--перебираю пагинатор $users --}}
    @forelse ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <a href="{{ route('users.show', $user) }}" class="btn">Просмотр</a>
                <a href="{{ route('users.edit', $user) }}" class="btn">Редактировать</a>

                {{--форма для удаления. Обязательно метод DELETE и CSRF-токен --}}
                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить пользователя?')">Удалить</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" style="text-align: center;">Пользователей пока нет. Создайте первого!</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div style="margin-top: 20px;">
    {{-- вывод кнопок пагинации (Вперед/Назад, номера страниц) --}}
    {{ $users->links() }}
</div>

</body>
</html>
