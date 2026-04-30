@extends('layout.template')
@section('title', 'Edit Data Movie')
@section('content')
    <a href="/movies/data" class="btn btn-secondary mt-4 mb-3">Kembali ke List</a>
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h2 class="h5 mb-0">Edit Movie: {{ $movie->judul }}</h2>
        </div>
        <div class="card-body">
            <form action="/movies/{{ $movie->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="id" class="form-label">ID Film:</label>
                    <input type="text" class="form-control" id="id" name="id" value="{{ $movie->id }}" disabled>
                </div>
                
                @include('partials._movie-form-fields')

                <div class="mb-3">
                    <label class="form-label">Foto Sebelumnya:</label><br>
                    @if($movie->foto_sampul)
                        <img src="/images/{{ $movie->foto_sampul }}" class="img-thumbnail" alt="{{ $movie->judul }}" width="150px">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="foto_sampul" class="form-label">Update Foto Sampul (Opsional):</label>
                    <input type="file" class="form-control" id="foto_sampul" name="foto_sampul">
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
