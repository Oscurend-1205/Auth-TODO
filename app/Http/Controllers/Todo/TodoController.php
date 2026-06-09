<?php

namespace App\Http\Controllers\Todo;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();
        return view('todo.app', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'task' => 'required |min : 5 | max: 25'
        ], [
            'task.required' => 'Task Wajib Diisi',
            'task.min' => 'Task Minimal 5 Karakter',
            'task.max' => 'Task Maksimum 25 Karakter',
        ]);

        $data = [
            'task' => $request->input('task'),
            'is_done' => false
        ];
        Todo::create($data);

        return redirect()->route('todo')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $request->validate([
            'task' => 'required|min:5|max:25'
        ], [
            'task.required' => 'Task wajib diisi',
            'task.min' => 'Task minimal 5 karakter',
            'task.max' => 'Task maksimal 25 karakter'

        ]);

        $todo = Todo::findOrFail($id);

        $todo->update([
            'task' => $request->input('task'),
            'is_done' => $request->boolean('is_done')
        ]);

        return redirect()->route('todo')->with('success', 'Task berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todo')->with('success', 'Task berhasil dihapus');
    }

    /**
     * API simple endpoint (JSON)
     */
    public function apiIndex()
    {
        $todos = Todo::all();
        
        return response()->json([
            'status' => 'success',
            'data' => $todos
        ], 200);
    }
}
