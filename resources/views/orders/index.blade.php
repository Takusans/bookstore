@extends('layouts.app')

@section('title', 'Order History')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2>Order History</h2>
                <p class="text-muted">Your book orders</p>
            </div>
        </div>

@foreach ($orders as $order)
           <!-- Order 1 -->
           <div class="row mb-3">
               <div class="col-12">
                   <div class="card">
                       <div class="card-body">
                           <div class="row">
                               <div class="col-md-8">
                                   <div class="d-flex align-items-center mb-2">
                                       <span class="badge bg-success me-2">{{ $order->status }}</span>
                                       <small class="text-muted">Order #ORD{{ $order->id }}</small>
                                   </div>
                                   <h5>{{ $order->book->title }}</h5>
                                   <p class="text-muted mb-1">{{ $order->book->author }}</p>
                               </div>
                               <div class="col-md-4">
                                   <div class="text-end">
                                       <p class="mb-1"><strong>${{ $order->total_price }}</strong></p>
                                       <p class="text-muted small mb-2">Ordered: {{ $order->created_at }}</p>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       @endforeach

        <!-- Pagination -->
        <div class="row">
           <div class="col-12">
               {{ $orders->links() }}
           </div>
       </div>
    </div>
@endsection
