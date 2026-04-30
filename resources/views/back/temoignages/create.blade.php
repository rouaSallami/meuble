@extends('back.layout.layout')

@section('content')

<h2>Ajouter Témoignage</h2>

<form action="{{ route('temoignages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Nom" class="form-control mb-2">

    <input type="text" name="job" placeholder="Job" class="form-control mb-2">

    <textarea name="description" placeholder="Description (max 100 chars)" class="form-control mb-2"></textarea>

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-success">Enregistrer</button>

</form>

@endsection