@extends('layouts.app')

@section('title', 'Bookstore - All Books')

@section('content')
    <div class="container">
        <h1 class="mb-4">Our Book Collection</h1>

        <div class="row">
            @foreach ($books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                            style="height: 300px;">
                            <i class="fas fa-book fa-3x text-muted"></i>
                            <img src="https://dummyimage.com/400" class="h-100 w-100 object-fit-cover" />
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <p class="card-text text-muted">{{ $book->author }}</p>
                            <p class="card-text">{{ $book->description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary mb-0">${{ $book->price }}</span>
                                <a href="/books/{{$book->id}}" class="btn btn-outline-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
