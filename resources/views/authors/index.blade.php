@extends('layouts.app')

@section('title', 'Authors')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-person-fill"></i> Authors</h1>
        <a href="{{ route('authors.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Author
        </a>
    </div>

    @if($authors->count() > 0)
    <div class="row">
        @foreach($authors as $author)
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $author->name }}</h5>
                    <p class="card-text">
                        <i class="bi bi-envelope"></i> {{ $author->email }}<br>
                        <i class="bi bi-geo-alt"></i> {{ $author->nationality }}<br>
                        <i class="bi bi-book"></i> {{ $author->books_count }} book(s)
                    </p>
                    @if($author->biography)
                        <p class="card-text"><small class="text-muted">{{ Str::limit($author->biography, 100) }}</small></p>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <div class="btn-group" role="group">
                        <a href="{{ route('authors.show', $author) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure? This will delete all books by this author!')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $authors->links() }}
    </div>
    @else
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No authors found. <a href="{{ route('authors.create') }}">Add one now!</a>
    </div>
    @endif
</div>
@endsection