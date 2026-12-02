<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use App\Services\StudentService;
use App\Http\Requests\student\StoreStudentRequest;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $studentService
    )
    {
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        $student = $this->studentService->createStudent($data);
        dd($student);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }
}
