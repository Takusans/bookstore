@extends('layouts.app')

@section('title', 'The Great Gatsby')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Books</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{$book->title}}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-4">
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="fas fa-book fa-5x text-muted"></i>
                    <img src="https://dummyimage.com/400" class="h-100 w-100 object-fit-cover"/>
                </div>
            </div>
            <div class="col-md-8">
                <h1 class="mb-3">{{$book->title}}</h1>
                <p class="text-muted h5 mb-3">{{$book->author}}</p>
                <p class="mb-4">{{$book->description}}</p>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <h3 class="text-primary mb-0">${{$book->price}}</h3>
                                <p class="text-muted mb-0">Price</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <h3 class="text-success mb-0">15</h3>
                                <p class="text-muted mb-0">In Stock</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="/" class="btn btn-outline-secondary">Back to Books</a>
                    <a href="/orders/create?book_id={{$book->id}}" class="btn btn-primary">Place Order</a>
                </div>
            </div>
        </div>
    </div>
@endsection
