<form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $article->title }}" class="form-control mb-2">
    <input type="text" name="author" value="{{ $article->author }}" class="form-control mb-2">
    <textarea name="description" class="form-control mb-2">{{ $article->description }}</textarea>

    <div class="mb-2">
        <img src="{{ asset('images/'.$article->image) }}" width="80">
    </div>
    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-primary">Update</button>
</form>