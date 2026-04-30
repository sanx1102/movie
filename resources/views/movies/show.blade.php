@extends('layout.template')

@section('title', $movie['judul'])

@section('content')
<a href="/" class="btn btn-secondary mt-4 mb-3">Kembali ke Home</a>
<div class="card mb-3 shadow-sm">
    <div class="row g-0">
      <div class="col-md-4">
        <img src="/images/{{ $movie['foto_sampul'] }}" class="img-fluid rounded-start h-100 object-fit-cover" alt="{{ $movie['judul'] }}">
      </div>
      <div class="col-md-8">
        <div class="card-body">
          <h2 class="card-title text-primary">{{ $movie['judul'] }}</h2>
          <hr>
          <p class="card-text"><strong>Sinopsis:</strong><br> {{ $movie['sinopsis'] }}</p>
          <div class="mt-4">
              <p class="card-text mb-1"><strong>Kategori:</strong> <span class="badge bg-success">{{ $movie->category->nama_kategori ?? '-' }}</span></p>
              <p class="card-text mb-1"><strong>Tahun:</strong> {{ $movie['tahun'] }}</p>
              <p class="card-text mb-1"><strong>Pemain:</strong> {{ $movie['pemain'] }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
