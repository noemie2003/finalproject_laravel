@extends('layouts.app')

@section('title', 'Book Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0"><i class="bi bi-book"></i> Book Details</h3>
                </div>
                <div class="card-body">
                    <h2 class="mb-3">{{ $book->title }}</h2>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>ISBN:</strong> <code>{{ $book->isbn }}</code></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Published Year:</strong> {{ $book->published_year }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Author:</strong> 
                                <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->name }}</a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Category:</strong> 
                                <a href="{{ route('categories.show', $book->category) }}">
                                    <span class="badge bg-info">{{ $book->category->name }}</span>
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p><strong>Pages:</strong> {{ $book->pages }}</p>
                    </div>

                    <div class="mb-4">
                        <strong>Description:</strong>
                        <p class="mt-2">{{ $book->description }}</p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">
                            Created: {{ $book->created_at->format('M d, Y') }} | 
                            Updated: {{ $book->updated_at->format('M d, Y') }}
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this book?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection