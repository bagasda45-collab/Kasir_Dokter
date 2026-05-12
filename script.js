// script.js
let cart = [];

// Fungsi Format Rupiah
function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

// Fungsi Filter Pencarian Barang
function searchProduct() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        let name = card.getAttribute('data-name');
        if (name.includes(input)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Menambah barang ke keranjang
function addToCart(id, name, price, maxStok) {
    // Cek apakah item sudah ada di cart
    let existingItem = cart.find(item => item.id == id);
    
    if (existingItem) {
        if (existingItem.qty < maxStok) {
            existingItem.qty++;
            existingItem.subtotal = existingItem.qty * price;
        } else {
            alert('Jumlah melebihi stok yang tersedia!');
        }
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            qty: 1,
            maxStok: maxStok,
            subtotal: price
        });
    }
    renderCart();
}

// Mengubah kuantitas item di keranjang dari input number
function updateQty(id, newQty) {
    let item = cart.find(item => item.id == id);
    if (!item) return;

    if (newQty <= 0) {
        removeFromCart(id);
        return;
    }

    if (newQty > item.maxStok) {
        alert('Jumlah melebihi stok yang tersedia!');
        renderCart(); // re-render untuk mengembalikan value input ke max
        return;
    }

    item.qty = parseInt(newQty);
    item.subtotal = item.qty * item.price;
    renderCart();
}

// Menghapus barang dari keranjang
function removeFromCart(id) {
    cart = cart.filter(item => item.id != id);
    renderCart();
}

// Render isi keranjang ke dalam HTML
function renderCart() {
    let cartItemsContainer = document.getElementById('cartItems');
    let displaySubtotal = document.getElementById('displaySubtotal');
    let displayTotal = document.getElementById('displayTotal');
    let inputTotal = document.getElementById('inputTotal');

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div style="text-align:center; color: var(--text-secondary); margin-top: 50px;">
                <i class="fa-solid fa-cart-arrow-down" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                <p>Keranjang masih kosong</p>
            </div>
        `;
        displaySubtotal.innerText = 'Rp 0';
        displayTotal.innerText = 'Rp 0';
        inputTotal.value = 0;
        calculateChange();
        return;
    }

    let html = '';
    let grandTotal = 0;

    cart.forEach(item => {
        grandTotal += item.subtotal;
        html += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">Rp ${formatRupiah(item.price)}</div>
                </div>
                <div class="cart-item-actions">
                    <input type="number" class="qty-input" value="${item.qty}" min="1" max="${item.maxStok}" onchange="updateQty(${item.id}, this.value)">
                    <span style="font-weight:600; width:80px; text-align:right;">Rp ${formatRupiah(item.subtotal)}</span>
                    <button class="btn btn-danger btn-sm" style="padding: 4px 8px;" onclick="removeFromCart(${item.id})"><i class="fa-solid fa-times"></i></button>
                </div>
            </div>
        `;
    });

    cartItemsContainer.innerHTML = html;
    displaySubtotal.innerText = 'Rp ' + formatRupiah(grandTotal);
    displayTotal.innerText = 'Rp ' + formatRupiah(grandTotal);
    inputTotal.value = grandTotal;
    
    // Update data input JSON untuk dikirim ke PHP
    document.getElementById('cartDataInput').value = JSON.stringify(cart);
    calculateChange();
}

// Menghitung kembalian otomatis
function calculateChange() {
    let stringTotal = document.getElementById('inputTotal').value;
    let stringBayar = document.getElementById('inputBayar').value;

    let total = parseInt(stringTotal) || 0;
    let bayar = parseInt(stringBayar) || 0;

    let displayKembalian = document.getElementById('displayKembalian');
    
    if (bayar >= total && total > 0) {
        let kembalian = bayar - total;
        displayKembalian.innerText = 'Rp ' + formatRupiah(kembalian);
        displayKembalian.style.color = 'var(--secondary)';
    } else {
        displayKembalian.innerText = 'Rp 0';
        displayKembalian.style.color = 'inherit';
    }
}

// Final Submit validasi
function submitTransaction() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }

    let total = parseInt(document.getElementById('inputTotal').value) || 0;
    let bayar = parseInt(document.getElementById('inputBayar').value) || 0;

    if (bayar < total) {
        alert('Maaf, uang pembayaran kurang!');
        document.getElementById('inputBayar').focus();
        return;
    }

    // Submit the form
    document.getElementById('formTransaksi').submit();
}
