<?php

namespace App\Http\Controllers;

use App\Http\Requests\Group\StoreRequest; // Обратить внимание на путь!
use App\Services\GroupService;
use Illuminate\Http\JsonResponse;

class GroupController extends Controller
{
    // Внедрение зависимости через конструктор
    public function __construct(
        private readonly GroupService $groupService
    ) {}

    public function store(StoreRequest $request): JsonResponse
    {
        // Передаем только валидированные данные в сервис
        $group = $this->groupService->createGroup($request->validated());

        // Возвращаем ответ (статус 201 Created)
        return response()->json($group, 201, [], JSON_UNESCAPED_UNICODE);
    }
}
