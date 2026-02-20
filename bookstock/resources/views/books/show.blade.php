@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0">{{ $book->title }}</h3>
                <div>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="img-fluid rounded shadow mb-3"
                                 style="max-height: 400px; object-fit: cover;">
                        @else
                            <div class="bg-secondary d-inline-block text-white rounded" 
                                 style="width: 200px; height: 280px; line-height: 280px; font-size: 14px;">
                                No Cover Available
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Title:</strong></td>
                                <td>{{ $book->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>ISBN:</strong></td>
                                <td>{{ $book->isbn }}</td>
                            </tr>
                            <tr>
                                <td><strong>Category:</strong></td>
                                <td><span class="badge bg-info">{{ $book->category_name }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Author:</strong></td>
                                <td>
                                    <strong>{{ $book->author_name }}</strong>
                                    @if($book->author_bio)
                                        <br><small class="text-muted">{{ $book->author_bio }}</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Published Date:</strong></td>
                                <td>{{ date('F d, Y', strtotime($book->published_at)) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Description:</strong></td>
                                <td>{{ $book->description }}</td>
                            </tr>
                            <tr>
                                <td><strong>Added on:</strong></td>
                                <td>{{ date('F d, Y h:i A', strtotime($book->created_at)) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ date('F d, Y h:i A', strtotime($book->updated_at)) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <form action="{{ route('books.destroy', $book->id) }}" 
                      method="POST" 
                      style="display: inline-block;"
                      onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete Book
                    </button>
                </form>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Books List
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
