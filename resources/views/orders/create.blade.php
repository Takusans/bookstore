@extends('layouts.app')

@section('title', 'Place Order')

@section('content')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Books</a></li>
                <li class="breadcrumb-item"><a href="/books/book">Book</a></li>
                <li class="breadcrumb-item active" aria-current="page">Place Order</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Order Information</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="/orders/create">
                            @csrf

                            <!-- Customer Information -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Customer Information</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name *</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                            id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                            id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Shipping Address -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Shipping Address</h5>
                                <div class="mb-3">
                                    <label for="address_line1" class="form-label">Address Line 1 *</label>
                                    <input type="text" class="form-control @error('address_line1') is-invalid @enderror"
                                        id="address_line1" name="address_line1" value="{{ old('address_line1') }}" required>
                                    @error('address_line1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="address_line2" class="form-label">Address Line 2</label>
                                    <input type="text" class="form-control @error('address_line2') is-invalid @enderror"
                                        id="address_line2" name="address_line2" value="{{ old('address_line2') }}">
                                    @error('address_line2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label">City *</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                            id="city" name="city" value="{{ old('city') }}" required>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="state" class="form-label">State *</label>
                                        <input type="text" class="form-control @error('state') is-invalid @enderror"
                                            id="state" name="state" value="{{ old('state') }}" required>
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="zip_code" class="form-label">ZIP Code *</label>
                                        <input type="text" class="form-control @error('zip_code') is-invalid @enderror"
                                            id="zip_code" name="zip_code" value="{{ old('zip_code') }}" required>
                                        @error('zip_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Order Notes -->
                            <div class="mb-4">
                                <label for="notes" class="form-label">Order Notes (Optional)</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3"
                                    placeholder="Any special instructions or notes for your order...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <input name="book_id" value="{{ request('book_id') }}" hidden>
                                <button type="submit" class="btn btn-primary btn-lg">Make Payment</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Sample order items - in real app, this would come from session/cart -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://dummyimage.com/40x60" alt="The Great Gatsby" class="rounded"
                                    style="width: 40px; height: 60px; object-fit: cover;">
                                <div>
                                    <span>{{ $book->title }}</span>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="updateQuantity(-1)">-</button>
                                        <span class="quantity-display">1</span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="updateQuantity(1)">+</button>
                                    </div>
                                </div>
                            </div>
                            <span class="price-display">{{ $book->price }}}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span class="subtotal-amount">{{$book->price}}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>$5.99</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span>
                            <span class="tax-amount">$2.00</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span class="total-amount">{{$order->total_price}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let quantity = 1;
        const basePrice = 19.99;

        function updateQuantity(change) {
            const newQuantity = quantity + change;
            if (newQuantity >= 1) {
                quantity = newQuantity;
                document.querySelector('.quantity-display').textContent = quantity;

                const totalPrice = (basePrice * quantity).toFixed(2);
                document.querySelector('.price-display').textContent = `$${totalPrice}`;

                // Update subtotal
                const subtotal = (basePrice * quantity).toFixed(2);
                document.querySelector('.subtotal-amount').textContent = `$${subtotal}`;

                // Update tax (assuming 10% tax rate)
                const tax = (basePrice * quantity * 0.1).toFixed(2);
                document.querySelector('.tax-amount').textContent = `$${tax}`;

                // Update total
                const shipping = 5.99;
                const total = (parseFloat(subtotal) + parseFloat(tax) + shipping).toFixed(2);
                document.querySelector('.total-amount').textContent = `$${total}`;
            }
        }
    </script>
@endsection
