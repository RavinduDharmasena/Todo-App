<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoCreateRequest;
use App\Http\Requests\TodoUpdateRequest;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TodoController extends Controller
{
    function index() : JsonResponse {
        $todos = Todo::where('is_completed', false)->latest()->take(5)->get();
        return response()->json($todos);
    }

    function store(TodoCreateRequest $request) : JsonResponse {
        $todo = Todo::create($request->validated());
        return response()->json(['message' => 'Todo item created successfully', 'data' => $todo],Response::HTTP_CREATED);
    }

    function update(TodoUpdateRequest $request, Todo $todo) : JsonResponse {
        $todo->update([
            'is_completed' => $request->boolean('is_completed'), // coerces to true/false
        ]);

        return response()->json($todo->fresh(), Response::HTTP_OK);
    }
}
