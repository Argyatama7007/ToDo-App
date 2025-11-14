@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4 rounded-3">
    <h4 class="fw-bold mb-3">Tambah To-Do</h4>

    <form action="{{ route('todos.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="title" class="form-control" placeholder="Masukkan judul" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi"></textarea>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_done" id="is_done">
            <label class="form-check-label" for="is_done">
                Tandai sebagai selesai
            </label>
        </div>

        <button class="btn btn-primary px-4">Simpan</button>
    </form>
</div>

@endsection
