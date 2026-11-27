@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">

    <h3 class="mb-4">Point of Sale (POS)</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cashier.checkout') }}" method="POST">
        @csrf

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Daftar Produk</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            @forelse($products as $product)
                                <div class="col-md-4">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6>{{ $product->name }}</h6>

                                            <p class="text-muted mb-1">
                                                {{ $product->sku }}
                                            </p>

                                            <strong>
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </strong>

                                            <p class="small mt-2">
                                                Stok: {{ $product->stock }}
                                            </p>

                                            <label class="form-label">
                                                Jumlah
                                            </label>

                                            <input
                                                type="number"
                                                class="form-control product-quantity"
                                                data-id="{{ $product->id }}"
                                                data-name="{{ $product->name }}"
                                                data-price="{{ $product->price }}"
                                                min="0"
                                                max="{{ $product->stock }}"
                                                value="0"
                                            >

                                            <button
                                                type="button"
                                                class="btn btn-primary btn-sm w-100 mt-2 add-product"
                                                data-id="{{ $product->id }}"
                                            >
                                                Tambahkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Belum ada produk aktif dengan stok tersedia.</p>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Keranjang Belanja</h5>
                        <button type="button" id="clear-cart-btn" class="btn btn-outline-danger btn-sm">
                            Kosongkan
                        </button>
                    </div>

                    <div class="card-body">

                        <div id="cart-items">
                            <p class="text-muted">
                                Belum ada produk dipilih.
                            </p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="cart-subtotal">Rp 0</strong>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="discount-input" class="form-label mb-0 small">Diskon (Rp):</label>
                            <input
                                type="number"
                                name="discount"
                                id="discount-input"
                                class="form-control form-control-sm text-end"
                                style="width: 140px;"
                                value="0"
                                min="0"
                                step="1000"
                            >
                        </div>
                        <div id="discount-error" class="text-danger small mb-2" style="display: none;"></div>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <h5 class="mb-0">Total:</h5>
                            <h5 class="mb-0 text-primary"><span id="grand-total">Rp 0</span></h5>
                        </div>



                        <label class="form-label mt-3">
                            Metode Pembayaran
                        </label>

                        <select
                            name="payment_method"
                            id="payment-method"
                            class="form-select"
                            required
                        >
                            <option value="cash">Tunai</option>
                            <option value="qris">QRIS (Simulasi)</option>
                            <option value="debit">Debit (Simulasi)</option>
                        </select>

                        <label class="form-label mt-3">
                            Uang Dibayarkan
                        </label>

                        <input
                            type="number"
                            name="amount_paid"
                            id="amount-paid"
                            class="form-control"
                            min="0"
                            step="0.01"
                            required
                        >

                        <p class="mt-3">
                            Kembalian:
                            <strong id="change">Rp 0</strong>
                        </p>

                        <label class="form-label mt-2">
                            Catatan Pesanan (Opsional)
                        </label>
                        <textarea
                            name="notes"
                            id="order-notes"
                            class="form-control"
                            rows="2"
                            placeholder="Contoh: Less sugar, meja no. 5"
                        ></textarea>

                        <button
                            type="submit"
                            class="btn btn-success w-100 mt-3"
                            id="checkout-button"
                            disabled
                        >
                            Proses Pembayaran
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
const cart = JSON.parse(sessionStorage.getItem('pos_cart') || '{}');

function saveCart() {
    sessionStorage.setItem('pos_cart', JSON.stringify(cart));
}

function rupiah(value) {
    return 'Rp ' + Number(value).toLocaleString('id-ID');
}

function renderCart() {
    saveCart();
    const container = document.getElementById('cart-items');
    let subtotal = 0;
    let html = '';

    Object.values(cart).forEach(item => {
        const itemSubtotal = item.price * item.quantity;
        subtotal += itemSubtotal;

        html += `
            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                <div>
                    <strong>${item.name}</strong>
                    <div class="small text-muted">
                        ${rupiah(item.price)}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary decrease-qty" data-id="${item.id}">-</button>
                        <span class="btn btn-light disabled px-2 fw-bold text-dark item-qty">${item.quantity}</span>
                        <button type="button" class="btn btn-outline-secondary increase-qty" data-id="${item.id}">+</button>
                    </div>
                    <div class="text-end" style="min-width: 80px;">
                        <strong>${rupiah(itemSubtotal)}</strong>
                    </div>
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-danger remove-item p-0 ms-1 text-decoration-none fs-5"
                        data-id="${item.id}"
                        title="Hapus item"
                    >
                        &times;
                    </button>
                </div>
                <input type="hidden"
                    name="items[${item.id}][product_id]"
                    value="${item.id}">
                <input type="hidden"
                    name="items[${item.id}][quantity]"
                    value="${item.quantity}">
            </div>
        `;
    });

    container.innerHTML = html || '<p class="text-muted">Belum ada produk dipilih.</p>';
    document.getElementById('cart-subtotal').textContent = rupiah(subtotal);

    const discountInput = document.getElementById('discount-input');
    const discountError = document.getElementById('discount-error');
    let discount = Number(discountInput?.value) || 0;

    let isDiscountValid = true;
    if (discount < 0) {
        discountError.textContent = 'Nilai diskon tidak boleh negatif!';
        discountError.style.display = 'block';
        isDiscountValid = false;
    } else if (subtotal > 0 && discount > subtotal) {
        discountError.textContent = 'Diskon tidak boleh melebihi subtotal belanja!';
        discountError.style.display = 'block';
        isDiscountValid = false;
    } else {
        discountError.style.display = 'none';
    }

    const grandTotal = Math.max(0, subtotal - (isDiscountValid ? discount : 0));
    document.getElementById('grand-total').textContent = rupiah(grandTotal);
    document.getElementById('checkout-button').disabled = (subtotal <= 0 || !isDiscountValid);

    calculateChange();
}

document.querySelectorAll('.add-product').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.dataset.id;
        const input = document.querySelector(
            `.product-quantity[data-id="${id}"]`
        );

        const quantity = Number(input.value);
        const maxStock = Number(input.max);

        if (!Number.isInteger(quantity) || quantity < 1) {
            alert('Masukkan jumlah minimal 1.');
            return;
        }

        const currentQuantity = cart[id]?.quantity || 0;

        if (currentQuantity + quantity > maxStock) {
            alert('Jumlah melebihi stok yang tersedia.');
            return;
        }

        cart[id] = {
            id: id,
            name: input.dataset.name,
            price: Number(input.dataset.price),
            quantity: currentQuantity + quantity
        };

        input.value = 0;
        renderCart();
    });
});

document.getElementById('cart-items').addEventListener('click', function(e) {
    const id = e.target.dataset.id;
    if (!id) return;

    if (e.target.classList.contains('remove-item')) {
        delete cart[id];
        renderCart();
    } else if (e.target.classList.contains('increase-qty')) {
        if (cart[id]) {
            const input = document.querySelector(`.product-quantity[data-id="${id}"]`);
            const maxStock = input ? Number(input.max) : 999;
            if (cart[id].quantity < maxStock) {
                cart[id].quantity += 1;
                renderCart();
            } else {
                alert('Jumlah melebihi stok yang tersedia.');
            }
        }
    } else if (e.target.classList.contains('decrease-qty')) {
        if (cart[id] && cart[id].quantity > 1) {
            cart[id].quantity -= 1;
            renderCart();
        }
    }
});

document.getElementById('clear-cart-btn')?.addEventListener('click', function() {
    if (Object.keys(cart).length === 0) {
        alert('Keranjang belanja masih kosong.');
        return;
    }
    if (confirm('Yakin ingin mengosongkan seluruh isi keranjang belanja?')) {
        for (const k in cart) delete cart[k];
        renderCart();
    }
});

document.getElementById('discount-input')?.addEventListener('input', function() {
    renderCart();
});

function calculateChange() {
    const subtotal = Object.values(cart).reduce(
        (sum, item) => sum + item.price * item.quantity,
        0
    );
    const discount = Number(document.getElementById('discount-input')?.value) || 0;
    const grandTotal = Math.max(0, subtotal - (discount <= subtotal ? discount : 0));

    const paid = Number(document.getElementById('amount-paid').value) || 0;
    const change = Math.max(0, paid - grandTotal);

    document.getElementById('change').textContent = rupiah(change);
}

document.getElementById('amount-paid').addEventListener(
    'input',
    calculateChange
);

document.querySelector('form[action*="checkout"]')?.addEventListener('submit', function() {
    sessionStorage.removeItem('pos_cart');
    const checkoutBtn = document.getElementById('checkout-button');
    if (checkoutBtn) {
        checkoutBtn.disabled = true;
        checkoutBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    }
});

// Inisialisasi awal render keranjang dari session
renderCart();
</script>
@endsection
