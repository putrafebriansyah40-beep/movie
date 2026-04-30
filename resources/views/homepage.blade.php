@extends('layouts.app')
@section('title', 'Homepage')
@section('content')

<h1>Popular Movie</h1>
<div class="row">
    @foreach ($movies as $movie)
        @include('partials.movie-card')
    @endforeach
    <div class="d-flex justify-content-center">
        {{ $movies->links() }}
    </div>
</div>
@endsection
