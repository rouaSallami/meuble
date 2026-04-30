@extends('back.layout.layout')

@section('content')

<h2>Gestion des Témoignages</h2>

<a href="{{ route('temoignages.create') }}" class="btn btn-primary mb-3">
    Ajouter Témoignage
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Job</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($testimonials as $testimonial)
        <tr>
            <td>
                <img src="{{ asset('images/'.$testimonial->image) }}" width="80">
            </td>
            <td>{{ $testimonial->name }}</td>
            <td>{{ $testimonial->job }}</td>
            <td>{{ $testimonial->description }}</td>
            <td>
                <a href="{{ route('temoignages.edit', $testimonial->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('temoignages.destroy', $testimonial->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection