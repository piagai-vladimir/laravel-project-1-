<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\College\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class StudentService
{
    /**список студентов с пагинацией*/
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Student::query()->paginate($perPage);
    }

    public function getById(int $id): Student
    {
        return Student::query()->findOrFail($id);
    }

    /**создание студента*/
    public function createStudent(array $data): Student
    {
        $student = Student::create($data);
        return $student;
    }

    public function store(array $data): Student
    {
        return Student::create($data);
    }

    public function update(Student|int $student, array $data): Student
    {
        $model = $student instanceof Student ? $student : $this->getById($student);
        $model->fill($data);
        $model->save();
        return $model->refresh();
    }

    public function delete(Student|int $student): bool
    {
        $model = $student instanceof Student ? $student : $this->getById($student);
        return (bool) $model->delete();
    }
}
