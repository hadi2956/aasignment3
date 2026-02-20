@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Books List</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Add New Book</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($books->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="img-thumbnail" 
                                     style="width: 60px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-inline-block text-white text-center" 
                                     style="width: 60px; height: 80px; line-height: 80px; font-size: 12px;">
                                    No Cover
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $book->title }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($book->description, 50) }}</small>
                        </td>
                        <td>{{ $book->isbn }}</td>
                        <td>
                            <span class="badge bg-info">{{ $book->category_name }}</span>
                        </td>
                        <td>{{ $book->author_name }}</td>
                        <td>{{ date('M d, Y', strtotime($book->published_at)) }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('books.show', $book->id) }}" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="View">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="{{ route('books.edit', $book->id) }}" 
                                   class="btn btn-sm btn-outline-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('books.destroy', $book->id) }}" 
                                      method="POST" 
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger" 
                                            title="Delete">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-center py-5">
        <h4 class="text-muted">No books found</h4>
        <p class="text-muted">Start by adding your first book to the library.</p>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Add New Book</a>
    </div>
@endif
@endsection
