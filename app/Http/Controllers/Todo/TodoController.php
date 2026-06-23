<?php

namespace App\Http\Controllers\Todo;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;
use App\Http\Requests\TodoRequest;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        // Fitur pencarian otomatis jika input search terisi
        $search = $request->get('search');
        if ($search) {
            $todos = Todo::where('task', 'like', "%$search%")->get();
        } else {
            $todos = Todo::orderBy('created_at', 'desc')->get();
        }
        
        return view('todo.app', compact('todos'));
    }

    public function store(TodoRequest $request)
    {
        Todo::create($request->validated());

        return redirect()->route('todo')->with('success', 'Task berhasil ditambahkan!');
    }

    public function update(TodoRequest $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update($request->validated());

        return redirect()->route('todo')->with('success', 'Task berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todo')->with('success', 'Task berhasil dihapus!');
    }
}