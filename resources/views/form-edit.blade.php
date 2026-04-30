@extends('layouts.app')
@section('title', 'Edit Data Movie')
@section('content')

<h2 class="mb-4">Edit Movie</h2>
<form action="{{ route('movies.update', ['movie' => $movie->id]) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="id" class="form-label">ID Film:</label>
        <input type="text" class="form-control" id="id" name="id"
               value="{{ $movie->id }}" disabled>
    </div>
    @include('partials.movie-form')
    <div class="mb-3">
        <label class="form-label">Foto Sebelumnya:</label>
        <img src="/images/{{ $movie->foto_sampul }}"
             class="img-thumbnail" width="100px" alt="foto sampul">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
@endsection
