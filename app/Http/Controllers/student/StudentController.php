<?php

declare(strict_types=1);

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use App\Http\Requests\student\StoreStudentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request; //добавлю для обновления, если пока нет UpdateStudentRequest

class StudentController extends Controller
{
    public function __construct(
        private readonly StudentService $studentService
    ) {}

    public function index(): View
    {
        $students = $this->studentService->getAllPaginated(15);
        return view('student.index', compact('students'));
    }

    public function create(): View
    {
        //получаю все группы (если модель Group лежит в App\Models\College\Group)
        $groups = \App\Models\College\Group::all();
        return view('student.create', compact('groups'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->studentService->store($request->validated());
        return redirect()->route('students.index')->with('status', 'Студент успешно создан!');
    }

    public function show(int $student): View
    {
        $student = $this->studentService->getById($student);
        return view('student.show', compact('student'));
    }

    public function edit(int $student): View
    {
        $student = $this->studentService->getById($student);
        $groups = \App\Models\College\Group::all(); //передаю группы для выпадающего списка
        return view('student.edit', compact('student', 'groups'));
    }

    public function update(Request $request, int $student): RedirectResponse
    {
        //в идеале создать UpdateStudentRequest, но пока использую валидацию прямо здесь
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'middle_name'=> ['nullable', 'string', 'max:255'],
            'email'      => ['required', 'email:rfc,dns', 'max:255', 'unique:students,email,' . $student],
            'birth_date' => ['nullable', 'date'],
            'group_id'    => ['required', 'integer', 'exists:groups,id'],
            'is_active'  => ['boolean']
        ]);

        //обрабатываю чекбокс (если галочка не стоит, в запросе ничего не придет, поэтому ставлю false)
        $data['is_active'] = $request->has('is_active');

        $this->studentService->update($student, $data);

        return redirect()->route('students.index')->with('status', 'Студент успешно обновлён!');
    }

    public function destroy(int $student): RedirectResponse
    {
        $this->studentService->delete($student);
        return redirect()->route('students.index')->with('status', 'Студент удалён!');
    }
}
