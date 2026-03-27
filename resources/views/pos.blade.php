<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zentro POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('css/pos-style.css') }}">

</head>
<body class="pos-container">
    <div class="left-panel">
        <div class="cafe-header">
            <h1>Sargo Cafe</h1>
            <p>Point of Sale</p>
        </div>

        <div class="category-tabs" id="category-tabs">
            @foreach ($categories as $category)
                <button class="category-tab" onclick="filterCategory('{{ $category->id }}')" id="tab-{{ $category->id }}">{{ $category->name }}</button>
            @endforeach
        </div>

        <div class="products-grid" id="product-list">
            @foreach ($products as $product)
                <div class="product-card" data-category="{{ $product->category_id }}" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                    <div class="product-icon"></div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">₱{{ number_format($product->price, 2) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="right-panel">
        <div class="welcome-header">
            <h2>Welcome!</h2>
            <p>Cashier Mode</p>
        </div>

        <div class="order-summary">
            <div class="summary-row">
                <span class="summary-label">🗑 SubTotal:</span>
                <span class="summary-value">₱<span id="subtotal">0.00</span></span>
            </div>
            <div class="summary-row">
                <span class="summary-label service-label">Service 10%:</span>
                <span class="service-value">₱<span id="service">0.00</span></span>
            </div>
        </div>

        <div class="cart-container" id="cart-items"></div>

        <div class="cash-section">
            <h4>Change</h4>
            <div class="cash-buttons">
                @foreach ([20, 50, 100, 200, 500, 1000] as $amount)
                    <button class="cash-button" onclick="setCash({{ $amount }})">₱{{ $amount }}</button>
                @endforeach
            </div>
            <button class="clear-button" onclick="clearCart()">Clear Cart</button>
        </div>

        <div class="cash-change-section">
            <div class="cash-row">
                <span class="cash-label">Cash Received:</span>
                <span class="cash-value">₱<span id="cash">0.00</span></span>
            </div>
            <div class="cash-row change">
                <span class="cash-label">Change:</span>
                <span class="change-value">₱<span id="change">0.00</span></span>
            </div>
        </div>

        <div class="payment-methods">
            <button class="payment-button payment-gcash">GCash</button>
            <button class="payment-button payment-card">Card</button>
            <button class="payment-button payment-cash">Cash</button>
        </div>
    </div>

    <script>
        let selectedCategory = null;
        let subtotal = 0;
        let cart = [];
        let cash = 0;

        function filterCategory(id) {
            selectedCategory = id;
            document.querySelectorAll('.product-card').forEach(card => {
                card.style.display = card.dataset.category === id ? 'block' : 'none';
            });

            document.querySelectorAll('.category-tab').forEach(btn => btn.classList.remove('active'));
            document.getElementById('tab-' + id).classList.add('active');
        }

        function addToCart(id, name, price) {
            cart.push({ id, name, price });
            subtotal += price;
            renderCart();
        }

        function removeFromCart(index) {
            if (cart[index]) {
                subtotal -= cart[index].price;
                cart.splice(index, 1);
                renderCart();
            }
        }

        function renderCart() {
            const service = subtotal * 0.10;
            const total = subtotal + service;

            document.getElementById('subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('service').innerText = service.toFixed(2);

            const change = Math.max(0, cash - total);
            document.getElementById('change').innerText = change.toFixed(2);
            document.getElementById('cash').innerText = cash.toFixed(2);

            const cartItems = cart.map((item, index) => `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">₱${item.price.toFixed(2)}</div>
                    </div>
                    <button class="remove-button" onclick="removeFromCart(${index})">×</button>
                </div>
            `).join('');

            document.getElementById('cart-items').innerHTML = cartItems || `<div class='cart-empty'><div class='cart-empty-icon'>🛒</div><div class='cart-empty-text'>No items in cart</div></div>`;
        }

        function setCash(amount) {
            cash = amount;
            renderCart();
        }

        function clearCart() {
            cart = [];
            subtotal = 0;
            cash = 0;
            renderCart();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const firstTab = document.querySelector('.category-tab');
            if (firstTab) firstTab.click();
        });
    </script>
</body>
</html>
