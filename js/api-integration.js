// Updated main.js - Integration dengan Backend API
// File ini menggantikan fungsi-fungsi lama dengan API calls

const API_URL = 'http://localhost/Lyncake/api';
let authToken = localStorage.getItem('auth_token');
let currentUser = JSON.parse(localStorage.getItem('user_data') || '{}');

// ════════════════ API REQUEST HELPER ════════════════
async function apiRequest(endpoint, method = 'GET', data = null, skipAuth = false) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        }
    };

    if (authToken && !skipAuth) {
        options.headers['Authorization'] = `Bearer ${authToken}`;
    }

    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`${API_URL}/${endpoint}`, options);
        const result = await response.json();
        
        // Handle token expired
        if (response.status === 401 && !skipAuth) {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user_data');
            authToken = null;
            goTo('lo');
            showToast('Session expired, silahkan login kembali');
            return null;
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        showToast('Terjadi kesalahan: ' + error.message);
        return null;
    }
}

// ════════════════ AUTHENTICATION ════════════════
async function loginUser(email, password) {
    const result = await apiRequest('auth/login', 'POST', { email, password }, true);
    if (result && result.success) {
        authToken = result.token;
        currentUser = result.user;
        localStorage.setItem('auth_token', authToken);
        localStorage.setItem('user_data', JSON.stringify(currentUser));
        
        // Redirect berdasarkan role
        if (currentUser.role === 'admin') {
            window.location.href = 'lyncakes-admin.html';
        } else {
            goTo('home');
            loadProducts();
        }
        showToast('Login berhasil! 🎉');
    } else {
        showToast('Login gagal: ' + (result?.message || 'Unknown error'));
    }
}

async function registerUser(name, email, password, phone) {
    const result = await apiRequest('auth/register', 'POST', { name, email, password, phone }, true);
    if (result && result.success) {
        showToast('Registrasi berhasil! Silahkan login.');
        document.getElementById('siEmail').value = email;
        document.getElementById('siPassword').value = '';
        selectTab('siTab', 'slo');
    } else {
        showToast('Registrasi gagal: ' + (result?.message || 'Unknown error'));
    }
}

async function logoutUser() {
    const result = await apiRequest('auth/logout', 'POST');
    if (result && result.success) {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user_data');
        authToken = null;
        currentUser = {};
        goTo('lo');
        showToast('Logout berhasil');
    }
}

// ════════════════ PRODUCTS ════════════════
async function loadProducts(tag = 'all') {
    const result = await apiRequest(`products/list?tag=${tag}`, 'GET', null, true);
    if (result && result.success) {
        products = result.data; // Update global products array
        renderMenuList(result.data);
    }
}

async function searchMenuAPI(query) {
    if (!query) {
        loadProducts();
        return;
    }
    
    const result = await apiRequest(`products/list?search=${encodeURIComponent(query)}`, 'GET', null, true);
    if (result && result.success) {
        renderMenuList(result.data);
    }
}

async function loadProductDetail(id) {
    const result = await apiRequest(`products/detail?id=${id}`, 'GET', null, true);
    if (result && result.success) {
        currentProduct = result.data;
        document.getElementById('detName').textContent = currentProduct.name;
        document.getElementById('detPrice').textContent = 'IDR ' + currentProduct.price.toLocaleString('id-ID');
        document.getElementById('detRating').textContent = currentProduct.rating;
        document.getElementById('detStars').textContent = '★'.repeat(Math.round(currentProduct.rating)) + '☆'.repeat(5 - Math.round(currentProduct.rating));
        document.getElementById('detDesc').textContent = currentProduct.description;
        document.getElementById('detImg').src = currentProduct.img;
        document.getElementById('favBtn').textContent = favorites.has(id) ? '♥' : '♡';
        document.getElementById('favBtn').style.color = favorites.has(id) ? '#e53e3e' : '';
        
        // Load reviews
        loadProductReviews(id);
        goTo('det');
    }
}

// ════════════════ REVIEWS ════════════════
async function loadProductReviews(productId) {
    const result = await apiRequest(`reviews/product?product_id=${productId}`, 'GET', null, true);
    if (result && result.success) {
        renderReviewsAPI(result.data);
    }
}

function renderReviewsAPI(reviewsData) {
    const el = document.getElementById('reviewList');
    if (!reviewsData || !reviewsData.length) {
        el.innerHTML = '<div style="font-size:13px;color:var(--tm);padding-bottom:16px;">Belum ada ulasan. Jadilah yang pertama!</div>';
        return;
    }
    
    el.innerHTML = reviewsData.map(r => `
        <div class="review-item">
            <div class="review-avatar">${r.name.charAt(0).toUpperCase()}</div>
            <div class="review-content">
                <div class="review-user">
                    <span>${r.name}</span>
                    <span class="review-user-stars">${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</span>
                </div>
                <div class="review-text">${r.comment}</div>
            </div>
        </div>
    `).join('');
}

async function submitReviewAPI() {
    if (!authToken) {
        showToast('Silahkan login untuk memberikan ulasan');
        goTo('lo');
        return;
    }

    const name = document.getElementById('reviewName').value.trim() || 'Anonim';
    const text = document.getElementById('reviewText').value.trim();
    
    if (!text || tempModalRating === 0) {
        showToast('Mohon isi bintang dan ulasanmu');
        return;
    }

    const result = await apiRequest(
        `reviews/add?product_id=${currentProduct.id}`,
        'POST',
        {
            name: name,
            rating: tempModalRating,
            comment: text
        }
    );

    if (result && result.success) {
        closeReviewModal();
        showToast('Terima kasih atas ulasanmu! ⭐');
        loadProductReviews(currentProduct.id);
    }
}

// Override submitReview function
function submitReview() {
    submitReviewAPI();
}

// ════════════════ ORDERS ════════════════
async function submitOrderAPI() {
    if (!authToken) {
        showToast('Silahkan login untuk checkout');
        goTo('lo');
        return;
    }

    const keys = Object.keys(cart).filter(k => cart[k] > 0);
    if (!keys.length) {
        showToast('Keranjang masih kosong');
        return;
    }

    // Validate customer info
    const name = (document.getElementById('custName')?.value || '').trim();
    const phone = (document.getElementById('custPhone')?.value || '').trim();
    const address = (document.getElementById('custAddr')?.value || '').trim();
    const city = (document.getElementById('custCity')?.value || '').trim();
    const postal = (document.getElementById('custPostal')?.value || '').trim();

    if (!name || !phone || !address || !city) {
        showToast('Mohon lengkapi data penerima');
        return;
    }

    // Prepare order data
    const items = keys.map(k => ({
        product_id: parseInt(k),
        quantity: cart[k],
        price: products.find(p => p.id == k).price
    }));

    const subtotal = keys.reduce((s, k) => s + (products.find(p => p.id == k).price * cart[k]), 0);
    const shipping = selectedDelivery !== 'pickup' ? 5000 : 0;
    const total = subtotal + shipping;

    const orderData = {
        items: items,
        total_amount: total,
        payment_method: selectedPayment,
        delivery_type: selectedDelivery,
        customer_name: name,
        customer_phone: phone,
        customer_address: address,
        customer_city: city,
        customer_postal_code: postal
    };

    const result = await apiRequest('orders/create', 'POST', orderData);
    
    if (result && result.success) {
        // Clear cart
        cart = {};
        updateBadge();
        localStorage.removeItem('cart');
        
        // Show success
        document.getElementById('sucOrder').textContent = result.order_number;
        showToast('Pesanan berhasil dibuat! 🎉');
        goTo('suc');
        
        // Redirect ke order page setelah 3 detik
        setTimeout(() => {
            goTo('order');
            loadUserOrders();
        }, 3000);
    } else {
        showToast('Gagal membuat pesanan: ' + (result?.message || 'Unknown error'));
    }
}

async function loadUserOrders(status = 'all') {
    if (!authToken) {
        showToast('Silahkan login');
        return;
    }

    const endpoint = status === 'all' ? 'orders/my-orders' : `orders/my-orders?status=${status}`;
    const result = await apiRequest(endpoint);
    
    if (result && result.success) {
        renderOrdersList(result.data);
    }
}

function renderOrdersList(ordersData) {
    const el = document.getElementById('ordersList');
    
    if (!ordersData || !ordersData.length) {
        el.innerHTML = '<div style="text-align:center;padding:60px 20px;color:var(--tm);">Belum ada pesanan</div>';
        return;
    }

    el.innerHTML = ordersData.map(order => `
        <div class="order-card" onclick="viewOrderDetail(${order.id})">
            <div class="order-header">
                <div class="order-number">${order.order_number}</div>
                <div class="order-status" data-status="${order.status}">${order.status}</div>
            </div>
            <div class="order-info">
                <span>${order.created_at}</span>
                <span>${order.item_count} item</span>
            </div>
            <div class="order-total">IDR ${order.total_amount.toLocaleString('id-ID')}</div>
        </div>
    `).join('');
}

async function viewOrderDetail(orderId) {
    if (!authToken) return;
    
    const result = await apiRequest(`orders/detail?id=${orderId}`);
    
    if (result && result.success) {
        const order = result.data;
        let itemsHtml = order.items.map(item => `
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #eee;">
                <div>
                    <div>${item.product_name}</div>
                    <div style="font-size:12px;color:var(--tm);">${item.quantity}x</div>
                </div>
                <div>IDR ${(item.price * item.quantity).toLocaleString('id-ID')}</div>
            </div>
        `).join('');

        // Show detail modal or new screen
        showToast(`Pesanan: ${order.order_number} - Status: ${order.status}`);
    }
}

// Override payment checkout
function renderPayTotal() {
    const keys = Object.keys(cart).filter(k => cart[k] > 0);
    const sub = keys.reduce((s,k) => s + (products.find(p => p.id == k).price * cart[k]), 0);
    const ship = selectedDelivery !== 'pickup' ? 5000 : 0;
    const total = sub + ship;
    
    const el = document.getElementById('payTotal');
    el.innerHTML = `
        <div class="pay-summary">
            <div class="sum-row"><span>Subtotal</span><span>IDR ${sub.toLocaleString('id-ID')}</span></div>
            <div class="sum-row"><span>Ongkir</span><span>${ship > 0 ? 'IDR '+ship.toLocaleString('id-ID') : 'Gratis'}</span></div>
            <div class="sum-row total"><span>Total</span><span>IDR ${total.toLocaleString('id-ID')}</span></div>
            <button class="btn-primary" onclick="submitOrderAPI()">Buat Pesanan →</button>
        </div>
    `;
}

// Override renderOrders untuk load dari API
function renderOrders(status = 'all') {
    loadUserOrders(status);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Check if logged in
    if (authToken && currentUser.id) {
        // Show user data
        if (document.getElementById('userGreeting')) {
            document.getElementById('userGreeting').textContent = `Hi, ${currentUser.name}!`;
        }
    }
});
