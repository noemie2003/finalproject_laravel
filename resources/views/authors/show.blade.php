@extends('layouts.app')

@section('title', 'Author Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-person"></i> Author Info</h4>
                </div>
                <div class="card-body">
                    <h3>{{ $author->name }}</h3>
                    <p class="mb-2"><i class="bi bi-envelope"></i> {{ $author->email }}</p>
                    <p class="mb-2"><i class="bi bi-geo-alt"></i> {{ $author->nationality }}</p>
                    <p class="mb-0"><i class="bi bi-book"></i> {{ $author->books->count() }} book(s)</p>
                    
                    @if($author->biography)
                    <hr>
                    <h5>Biography</h5>
                    <p>{{ $author->biography }}</p>
                    @endif

                    <hr>
                    <small class="text-muted">
                        Created: {{ $author->created_at->format('M d, Y') }}
                    </small>
                </div>
                <div class="card-footer">
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure?')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-book-fill"></i> Books by {{ $author->name }}</h4>
                </div>
                <div class="card-body">
                    @if($author->books->count() > 0)
                    <div class="list-group">
                        @foreach($author->books as $book)
                        <a href="{{ route('books.show', $book) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $book->title }}</h5>
                                <small>{{ $book->published_year }}</small>
                            </div>
                            <p class="mb-1">{{ Str::limit($book->description, 100) }}</p>
                            <small class="text-muted">
                                <span class="badge bg-info">{{ $book->category->name }}</span>
                                {{ $book->pages }} pages
                            </small>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> This author has no books yet.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('authors.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Authors
        </a>
    </div>
</div>
@endsection