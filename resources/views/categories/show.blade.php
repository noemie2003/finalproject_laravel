@extends('layouts.app')

@section('title', 'Category Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="bi bi-tag"></i> Category Info</h4>
                </div>
                <div class="card-body">
                    <h3>{{ $category->name }}</h3>
                    
                    @if($category->is_active)
                        <span class="badge bg-success mb-3">Active</span>
                    @else
                        <span class="badge bg-secondary mb-3">Inactive</span>
                    @endif

                    <p class="mb-2"><strong>Slug:</strong> <code>{{ $category->slug }}</code></p>
                    <p class="mb-2"><i class="bi bi-book"></i> {{ $category->books->count() }} book(s)</p>
                    
                    @if($category->description)
                    <hr>
                    <h5>Description</h5>
                    <p>{{ $category->description }}</p>
                    @endif

                    <hr>
                    <small class="text-muted">
                        Created: {{ $category->created_at->format('M d, Y') }}<br>
                        Updated: {{ $category->updated_at->format('M d, Y') }}
                    </small>
                </div>
                <div class="card-footer">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure? This will delete all books in this category!')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-book-fill"></i> Books in {{ $category->name }}</h4>
                </div>
                <div class="card-body">
                    @if($category->books->count() > 0)
                    <div class="list-group">
                        @foreach($category->books as $book)
                        <a href="{{ route('books.show', $book) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $book->title }}</h5>
                                <small>{{ $book->published_year }}</small>
                            </div>
                            <p class="mb-1">{{ Str::limit($book->description, 100) }}</p>
                            <small class="text-muted">
                                By {{ $book->author->name }} • {{ $book->pages }} pages
                            </small>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No books in this category yet.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Categories
        </a>
    </div>
</div>
@endsection