@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-tags-fill"></i> Categories</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-warning
        ">
            <i class="bi bi-plus-circle"></i> Add New Category
        </a>
    </div>

    @if($categories->count() > 0)
    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        {{ $category->name }}
                        @if($category->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </h5>
                    <p class="card-text">
                        @if($category->description)
                            {{ Str::limit($category->description, 100) }}
                        @else
                            <em class="text-muted">No description</em>
                        @endif
                    </p>
                    <p class="card-text">
                        <small class="text-muted">
                            <i class="bi bi-book"></i> {{ $category->books_count }} book(s)
                        </small>
                    </p>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure? This will delete all books in this category!')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $categories->links() }}
    </div>
    @else
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No categories found. <a href="{{ route('categories.create') }}">Add one now!</a>
    </div>
    @endif
</div>
@endsection