<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Get All Todos
     */
    public function index()
    {
        $todos = Todo::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $todos
        ]);
    }

    /**
     * Create Todo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::create([
            'title' => $validated['title']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Todo Created',
            'data' => $todo
        ], 201);
    }

    /**
     * Single Todo
     */
    public function show(string $id)
    {
        $todo = Todo::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $todo
        ]);
    }

    /**
     * Update Todo
     */
    public function update(Request $request, string $id)
    {
        $todo = Todo::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_completed' => 'boolean'
        ]);

        $todo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo Updated',
            'data' => $todo
        ]);
    }

    /**
     * Delete Todo
     */
    public function destroy(string $id)
    {
        $todo = Todo::findOrFail($id);

        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Todo Deleted'
        ]);
    }
}