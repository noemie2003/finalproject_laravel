@extends('layouts.app')

@section('title', 'About - Book Library')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4">About Book Library</h1>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h3>IPT 301 Final Project</h3>
                    <p class="lead">This is a comprehensive Laravel-based Book Library Management System created as a final project for IPT 301.</p>
                    
                    <h4 class="mt-4">Features Implemented:</h4>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Bootstrap CSS Integration (CDN)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Static Pages (Home & About)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Database Connection & Migrations</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Models with Relationships</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Controllers (Resource Controllers)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Factories & Seeders</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Routing (Multiple Pages)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Blade Templating</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> HTML Forms</li>
                        <li class="list-group-item"><i class="bi bi-check-circle-fill text-success"></i> Full CRUD Functionality</li>
                    </ul>

                    <h4 class="mt-4">Database Structure:</h4>
                    <p>The system uses 3 related tables:</p>
                    <ul>
                        <li><strong>Authors</strong>: name, email, biography, nationality</li>
                        <li><strong>Categories</strong>: name, description, slug, is_active</li>
                        <li><strong>Books</strong>: title, isbn, description, pages, published_year (with foreign keys to authors and categories)</li>
                    </ul>

                    <h4 class="mt-4">Relationships:</h4>
                    <ul>
                        <li>One Author has many Books (One-to-Many)</li>
                        <li>One Category has many Books (One-to-Many)</li>
                        <li>Each Book belongs to one Author and one Category</li>
                    </ul>
                </div>
            </div>

            <div class="card bg-light">
                <div class="card-body">
                    <h5><i class="bi bi-info-circle"></i> Project Information</h5>
                    <p class="mb-1"><strong>Course:</strong> IPT 301</p>
                    <p class="mb-1"><strong>Deadline:</strong> November 21, 2025</p>
                    <p class="mb-0"><strong>Technology:</strong> Laravel 10, Bootstrap 5, MySQL</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection