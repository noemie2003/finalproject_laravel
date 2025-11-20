@extends('layouts.app')

@section('title', 'Home - Book Library')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="jumbotron bg-light p-5 rounded-lg mb-4">
        <h1 class="display-4">Welcome to Book Library</h1>
        <p class="lead">Discover, manage, and explore your favorite books with ease.</p>
        <hr class="my-4">
        <p>Browse through our extensive collection of books, authors, and categories.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('books.index') }}" role="button">
            <i class="bi bi-book"></i> Browse Books
        </a>
    </div>

    <!-- Features -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-book-fill text-primary" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Manage Books</h5>
                    <p class="card-text">Add, edit, and organize your book collection efficiently.</p>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-primary">View Books</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-fill text-success" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Track Authors</h5>
                    <p class="card-text">Keep track of your favorite authors and their works.</p>
                    <a href="{{ route('authors.index') }}" class="btn btn-outline-success">View Authors</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-tags-fill text-warning" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Organize Categories</h5>
                    <p class="card-text">Categorize books for easy discovery and browsing.</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-warning">View Categories</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection