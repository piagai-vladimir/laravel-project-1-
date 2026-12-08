<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * признак/роль студента.
     * заменить значение и поле под свою миграцию:
     * - если есть поле role: where('role', 'student')
     * - если есть флаг is_student: where('is_student', true)
     */
    private const STUDENT_ROLE = 'student';

    public function store(array $data): User
    {
        //обязательно хеширую пароль
        $data['password'] = Hash::make($data['password']);

        return User::create($data);
    }

    /**список студентов с пагинацией.*/
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()->paginate($perPage);
        //return User::query()
            //->where('role', self::STUDENT_ROLE) // или ->where('is_student', true)
            //->paginate($perPage);
    }

    /**альтернативное имя метода по ТЗ.*/
    public function getStudentsList(int $perPage = 15): LengthAwarePaginator
    {
        return $this->getAllPaginated($perPage);
    }

    /**
     * получение пользователя по ID с выбросом исключения, если записи нет.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function getById(int $id): User
    {
        return User::query()->findOrFail($id);
    }

    /**обновление учетной записи.*/
    public function update(User|int $user, array $data): User
    {
        $model = $user instanceof User ? $user : $this->getById($user);

        //если пароль передан и он не пустой — хешируем его
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        } else {
            //если пароль пустой, удаляем его из массива, чтобы не обнулить старый
            unset($data['password']);
        }

        $model->fill($data);
        $model->save();

        return $model->refresh();
    }

    /**удаление учетной записи.*/
    public function delete(User|int $user): bool
    {
        $model = $user instanceof User ? $user : $this->getById($user);

        return (bool) $model->delete();
    }
}
