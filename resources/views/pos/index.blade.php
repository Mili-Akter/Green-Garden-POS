@extends('layouts.main')

@section('title', 'POS')
@section('page_title', 'Point of Sale')

@section('styles')
<style>
    .product-card { cursor: pointer; transition: transform 0.2s; }
    .product-card:hover { transform: scale(1.02); }
    .cart-item { border-bottom: 1px solid #eee; padding: 10px 0; }
    .qty-btn { width: 30px; height: 30px; padding: 0; }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="mb-3">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link active bg-success filter-btn" href="#" data-category="all">All</a>
                </li>
                @foreach($categories as $category)
                <li class="nav-item">
                    <a class="nav-link text-dark filter-btn" href="#" data-category="{{ $category->id }}">{{ $category->name }}</a>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="row" id="productGrid">
            @foreach($products as $product)
            <div class="col-md-3 mb-3 product-card" data-category="{{ $product->category_id }}">
                <div class="card h-100" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" style="height: 100px; object-fit: cover;" alt="{{ $product->name }}">
                    @else
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 100px; background: linear-gradient(135deg, #d4edda 0%, #28a745 100%);">
                        @php $prodName = strtolower($product->name); @endphp
                        @if(str_contains($prodName, 'coffee') || str_contains($prodName, 'espresso') || str_contains($prodName, 'cappuccino') || str_contains($prodName, 'latte') || str_contains($prodName, 'americano') || str_contains($prodName, 'mocha'))
                            <i class="fas fa-mug-hot fa-2x text-white"></i>
                        @elseif(str_contains($prodName, 'juice') || str_contains($prodName, 'lassi') || str_contains($prodName, 'tea') || str_contains($prodName, 'water') || str_contains($prodName, 'drink'))
                            <i class="fas fa-glass-water fa-2x text-white"></i>
                        @elseif(str_contains($prodName, 'sandwich') || str_contains($prodName, 'burger') || str_contains($prodName, 'fries') || str_contains($prodName, 'nachos'))
                            <i class="fas fa-hamburger fa-2x text-white"></i>
                        @elseif(str_contains($prodName, 'rice') || str_contains($prodName, 'biryani') || str_contains($prodName, 'pasta') || str_contains($prodName, 'khicuri'))
                            <i class="fas fa-utensils fa-2x text-white"></i>
                        @elseif(str_contains($prodName, 'ice') || str_contains($prodName, 'brownie') || str_contains($prodName, 'cake'))
                            <i class="fas fa-birthday-cake fa-2x text-white"></i>
                        @else
                            <i class="fas fa-cheese fa-2x text-white"></i>
                        @endif
                    </div>
                    @endif
                    <div class="card-body text-center p-2">
                        <h6 class="card-title small">{{ $product->name }}</h6>
                        <p class="text-success fw-bold mb-0">৳ {{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Cart</h5></div>
            <div class="card-body" id="cartItems" style="max-height: 300px; overflow-y: auto;">
                <p class="text-muted text-center">Click products to add to cart</p>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between mb-2"><span>Subtotal:</span><span id="subtotal">৳ 0.00</span></div>
                <div class="d-flex justify-content-between mb-2"><span>Tax ({{ $taxPercent }}%):</span><span id="tax">৳ 0.00</span></div>
                <div class="d-flex justify-content-between mb-2"><span>Discount:</span><input type="number" id="discount" class="form-control form-control-sm w-50" value="0" min="0" step="0.01" onchange="updateTotal()"></div>
                <hr>
                <div class="d-flex justify-content-between mb-3"><strong>Total:</strong><strong id="total" class="text-success">৳ 0.00</strong></div>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select id="paymentMethod" class="form-control">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="mobile_banking">Mobile Banking</option>
                    </select>
                </div>
                <button type="button" class="btn btn-success w-100" onclick="placeOrder()"><i class="fas fa-check"></i> Place Order</button>
                <button type="button" class="btn btn-secondary w-100 mt-2" onclick="clearCart()"><i class="fas fa-trash"></i> Clear Cart</button>
            </div>
        </div>
    </div>
</div>

<form id="orderForm" method="POST" action="{{ route('pos.order') }}" style="display: none;">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <input type="hidden" name="items" id="orderItems">
    <input type="hidden" name="discount" id="orderDiscount">
    <input type="hidden" name="payment_method" id="orderPaymentMethod">
</form>

<script>
let cart = [];
let taxPercent = {{ $taxPercent }};

function addToCart(id, name, price) {
    let existing = cart.find(item => item.id === id);
    if (existing) { existing.quantity++; }
    else { cart.push({ id, name, price, quantity: 1 }); }
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    renderCart();
}

function updateQuantity(id, change) {
    let item = cart.find(item => item.id === id);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) removeFromCart(id);
        else renderCart();
    }
}

function renderCart() {
    let html = '';
    let subtotal = 0;
    if (cart.length === 0) {
        html = '<p class="text-muted text-center">Click products to add to cart</p>';
    } else {
        cart.forEach(item => {
            let itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            html += `
                <div class="cart-item d-flex justify-content-between align-items-center">
                    <div><strong>${item.name}</strong><br><small>৳ ${item.price} x ${item.quantity}</small></div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span class="mx-2">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        <button class="btn btn-sm btn-danger ms-2" onclick="removeFromCart(${item.id})"><i class="fas fa-times"></i></button>
                    </div>
                </div>`;
        });
    }
    document.getElementById('cartItems').innerHTML = html;
    updateTotals(subtotal);
}

function updateTotals(subtotal) {
    let discount = parseFloat(document.getElementById('discount').value) || 0;
    let tax = subtotal * (taxPercent / 100);
    let total = subtotal + tax - discount;
    document.getElementById('subtotal').textContent = '৳ ' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '৳ ' + tax.toFixed(2);
    document.getElementById('total').textContent = '৳ ' + total.toFixed(2);
}

function updateTotal() {
    let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    updateTotals(subtotal);
}

function clearCart() {
    cart = [];
    document.getElementById('discount').value = 0;
    renderCart();
}

function placeOrder() {
    if (cart.length === 0) { alert('Cart is empty!'); return; }
    document.querySelector('#orderForm input[name="_token"]').value = document.querySelector('meta[name="csrf-token"]').content;
    document.getElementById('orderItems').value = JSON.stringify(cart);
    document.getElementById('orderDiscount').value = document.getElementById('discount').value;
    document.getElementById('orderPaymentMethod').value = document.getElementById('paymentMethod').value;
    document.getElementById('orderForm').submit();
}

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.filter-btn').forEach(b => { b.classList.remove('active', 'bg-success'); b.classList.add('text-dark'); });
        this.classList.add('active', 'bg-success'); this.classList.remove('text-dark');
        let categoryId = this.dataset.category;
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = (categoryId === 'all' || card.dataset.category === categoryId) ? 'block' : 'none';
        });
    });
});
</script>
@endsection