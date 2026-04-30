@extends('layout.template')  
@section('title', 'Input Data Movie')  
@section('content')
    <a href="/movies/data" class="btn btn-secondary mt-4 mb-3">Kembali ke List</a>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Tambah Movie Baru</h2>
        </div>
        <div class="card-body">
            <form action="/movies" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="id" class="form-label">ID Film:</label>
                    <input type="text" class="form-control" id="id" name="id" value="{{ old('id') }}" required>
                </div>
                
                @include('partials._movie-form-fields')

                <div class="mb-3">
                    <label for="foto_sampul" class="form-label">Foto Sampul:</label>
                    <input type="file" class="form-control" id="foto_sampul" name="foto_sampul" required>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
