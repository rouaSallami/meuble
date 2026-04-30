@extends('back.layout.layout')

@section('content')

<h2>Modifier Témoignage</h2>

<form action="{{ route('temoignages.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $testimonial->name }}" class="form-control mb-2">

    <input type="text" name="job" value="{{ $testimonial->job }}" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2">{{ $testimonial->description }}</textarea>

    <div class="mb-2">
        <img src="{{ asset('images/'.$testimonial->image) }}" width="80">
    </div>

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-primary">Update</button>
</form>

@endsection