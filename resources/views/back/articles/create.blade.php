@extends('back.layout.layout')

@section('content')

<h2>Ajouter Article</h2>

<form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Titre" class="form-control mb-2">

    <input type="text" name="author" placeholder="Auteur" class="form-control mb-2">

    <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>

    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection