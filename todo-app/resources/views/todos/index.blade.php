@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Daftar To-Do</h3>
    <a href="{{ route('todos.create') }}" class="btn btn-primary shadow-sm px-4">
        + Buat To-Do
    </a>
</div>

@if ($todos->isEmpty())
    <div class="alert alert-info text-center py-4 shadow-sm">
        Belum ada To-Do. Klik tombol "Buat To-Do" di atas untuk menambahkan.
    </div>
@else
    <div class="row g-3">
        @foreach ($todos as $todo)
            <div class="col-md-4">
                <div class="todo-card p-3 shadow-sm bg-white rounded-3 h-100">

                    <h5 class="fw-bold mb-1">{{ $todo->title }}</h5>
                    <p class="text-muted small">{{ $todo->description }}</p>

                    {{-- Status --}}
                    <div class="mt-2">
                        @if($todo->is_done)
                            <span class="badge bg-success">Selesai</span>
                            <p class="text-muted small mb-1">
                                Selesai pada: {{ $todo->completed_at }}
                            </p>
                        @else
                            <span class="badge bg-warning text-dark">Belum Selesai</span>
                        @endif
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between mt-3">

                        {{-- Tombol Selesai / Batalkan --}}
                        <form action="{{ route('todos.toggle', $todo->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary">
                                {{ $todo->is_done ? 'Batalkan' : 'Selesai' }}
                            </button>
                        </form>

                        {{-- Tombol Delete --}}
                        <form action="{{ route('todos.destroy', $todo->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>

                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
