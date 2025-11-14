<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TodoController extends Controller
{
    // Halaman Home
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    // Form Create
    public function create()
    {
        return view('todos.create');
    }

    // Simpan Data
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'is_done' => 'nullable|boolean',
        ]);

        // jika selesai, set tanggal selesai
        if ($request->has('is_done')) {
            $data['completed_at'] = Carbon::now();
            $data['is_done'] = true;
        } else {
            $data['is_done'] = false;
            $data['completed_at'] = null;
        }

        Todo::create($data);

        return redirect()->route('todos.index');
    }

    public function toggle($id)
    {
        $todo = Todo::findOrFail($id);

        // Jika sebelumnya false → jadi true dan set tanggal selesai
        // Jika sebelumnya true → jadi false dan tanggal selesai dihapus
        $todo->is_done = !$todo->is_done;
        $todo->completed_at = $todo->is_done ? now() : null;
        $todo->save();

        return redirect()->route('todos.index');
    }

    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todos.index');
    }
}