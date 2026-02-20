@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Edit Book</h2>
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Book Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Author</label>
                    <select name="author_id" class="form-control" required>
                        <option value="">Select Author</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" 
                                {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label>ISBN Number</label>
                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}" required>
                @error('isbn') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $book->description) }}</textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Published At</label>
                <input type="date" name="published_at" class="form-control" 
                       value="{{ old('published_at', $book->published_at) }}" required>
                @error('published_at') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Cover Image</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
                <small class="text-muted">Leave empty to keep current image. Max size: 2MB</small>
                @error('cover_image') <span class="text-danger">{{ $message }}</span> @enderror
                
                @if($book->cover_image)
                    <div class="mt-2">
                        <small class="text-muted">Current Image:</small><br>
                        <img src="{{ asset('storage/' . $book->cover_image) }}" 
                             alt="{{ $book->title }}" 
                             class="img-thumbnail" 
                             style="width: 100px; height: 130px; object-fit: cover;">
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                <a href="{{ route('books.show', $book->id) }}" class="btn btn-info">View Book</a>
            </div>
        </form>
    </div>
</div>
@endsection
