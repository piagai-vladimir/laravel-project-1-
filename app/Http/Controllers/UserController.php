<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {
    }

    /**Список пользователей*/
    public function index(): View
    {
        $users = $this->userService->getAllPaginated(15);

        return view('users.index', compact('users'));
    }

    /**Форма создания пользователя*/
    public function create(): View
    {
        return view('users.create');
    }

    /**Сохранение нового пользователя*/
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->store($request->validated());

        return redirect()
            ->route('users.index')
            ->with('status', 'Пользователь успешно создан.');
    }

    /**Просмотр одного пользователя*/
    public function show(int $user): View
    {
        $user = $this->userService->getById($user);

        return view('users.show', compact('user'));
    }

    /**Форма редактирования пользователя*/
    public function edit(int $user): View
    {
        $user = $this->userService->getById($user);

        return view('users.edit', compact('user'));
    }

    /**Обновление пользователя*/
    public function update(UpdateUserRequest $request, int $user): RedirectResponse
    {
        $this->userService->update($user, $request->validated());

        return redirect()
            ->route('users.index')
            ->with('status', 'Пользователь успешно обновлён.');
    }

    /**Удаление пользователя*/
    public function destroy(int $user): RedirectResponse
    {
        $this->userService->delete($user);

        return redirect()
            ->route('users.index')
            ->with('status', 'Пользователь удалён.');
    }
}
