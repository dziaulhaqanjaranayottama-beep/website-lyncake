// Admin Panel Integration - Updated for Backend API
// Add this to lyncakes-admin.html

const ADMIN_API_URL = 'http://localhost/Lyncake/api';
let adminToken = localStorage.getItem('admin_token');
let adminUser = JSON.parse(localStorage.getItem('admin_user') || '{}');

// ════════════════ ADMIN API REQUEST ════════════════
async function adminApiRequest(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${adminToken}`
        }
    };

    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`${ADMIN_API_URL}/${endpoint}`, options);
        const result = await response.json();
        
        if (response.status === 401) {
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
            adminToken = null;
            window.location.href = 'adminuser.html';
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: error.message };
    }
}

// ════════════════ ADMIN AUTH ════════════════
async function adminLogin(email, password) {
    const result = await adminApiRequest('auth/login', 'POST', { email, password });
    
    if (result && result.success && result.user.role === 'admin') {
        adminToken = result.token;
        adminUser = result.user;
        localStorage.setItem('admin_token', adminToken);
        localStorage.setItem('admin_user', JSON.stringify(adminUser));
        
        // Redirect to admin dashboard
        window.location.href = 'lyncakes-admin.html';
        showToast('Login admin berhasil! 🎉');
    } else {
        showToast('Akses admin ditolak atau gagal login');
    }
}

async function adminLogout() {
    const result = await adminApiRequest('auth/logout', 'POST');
    if (result && result.success) {
        localStorage.removeItem('admin_token');
        localStorage.removeItem('admin_user');
        adminToken = null;
        window.location.href = 'adminuser.html';
        showToast('Logout berhasil');
    }
}

// ════════════════ PRODUCTS MANAGEMENT ════════════════
async function loadAllProducts() {
    const result = await adminApiRequest('products/list');
    if (result && result.success) {
        renderAdminProductsList(result.data);
    }
}

function renderAdminProductsList(products) {
    const el = document.getElementById('productsTable');
    if (!el) return;
    
    el.innerHTML = products.map(p => `
        <tr>
            <td>${p.id}</td>
            <td>${p.name}</td>
            <td>IDR ${p.price.toLocaleString('id-ID')}</td>
            <td>${p.rating}</td>
            <td>${p.tag}</td>
            <td>
                <button class="btn-edit" onclick="editProduct(${p.id})">Edit</button>
                <button class="btn-delete" onclick="deleteProduct(${p.id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

async function addNewProduct(formData) {
    const result = await adminApiRequest('products/add', 'POST', formData);
    if (result && result.success) {
        showToast('Produk berhasil ditambahkan!');
        document.getElementById('productForm').reset();
        loadAllProducts();
    } else {
        showToast('Gagal menambah produk: ' + (result?.message || 'Unknown error'));
    }
}

async function editProductAPI(productId, data) {
    const result = await adminApiRequest(`products/update?id=${productId}`, 'PUT', data);
    if (result && result.success) {
        showToast('Produk berhasil diupdate!');
        loadAllProducts();
    } else {
        showToast('Gagal update produk: ' + (result?.message || 'Unknown error'));
    }
}

async function deleteProduct(productId) {
    if (!confirm('Yakin ingin menghapus produk ini?')) return;
    
    const result = await adminApiRequest(`products/delete?id=${productId}`, 'DELETE');
    if (result && result.success) {
        showToast('Produk berhasil dihapus!');
        loadAllProducts();
    } else {
        showToast('Gagal menghapus produk: ' + (result?.message || 'Unknown error'));
    }
}

// ════════════════ ORDERS MANAGEMENT ════════════════
async function loadAllOrders(status = null) {
    let endpoint = 'orders/all?limit=50&offset=0';
    if (status) {
        endpoint += `&status=${status}`;
    }
    
    const result = await adminApiRequest(endpoint);
    if (result && result.success) {
        renderAdminOrdersList(result.data);
    }
}

function renderAdminOrdersList(orders) {
    const el = document.getElementById('ordersTable');
    if (!el) return;
    
    el.innerHTML = orders.map(o => `
        <tr>
            <td>${o.order_number || o.id}</td>
            <td>${o.name}</td>
            <td>${o.phone}</td>
            <td>IDR ${o.total_amount.toLocaleString('id-ID')}</td>
            <td>
                <select onchange="updateOrderStatus(${o.id}, this.value)" class="status-select">
                    <option value="proses" ${o.status === 'proses' ? 'selected' : ''}>Proses</option>
                    <option value="dikemas" ${o.status === 'dikemas' ? 'selected' : ''}>Dikemas</option>
                    <option value="dikirim" ${o.status === 'dikirim' ? 'selected' : ''}>Dikirim</option>
                    <option value="selesai" ${o.status === 'selesai' ? 'selected' : ''}>Selesai</option>
                    <option value="batal" ${o.status === 'batal' ? 'selected' : ''}>Batal</option>
                </select>
            </td>
            <td>
                <button class="btn-view" onclick="viewOrderDetail(${o.id})">Detail</button>
            </td>
        </tr>
    `).join('');
}

async function updateOrderStatus(orderId, status) {
    const result = await adminApiRequest(`orders/update-status?id=${orderId}&status=${status}`, 'PUT');
    if (result && result.success) {
        showToast('Status pesanan diupdate!');
        loadAllOrders();
    } else {
        showToast('Gagal update status: ' + (result?.message || 'Unknown error'));
    }
}

async function viewOrderDetail(orderId) {
    const result = await adminApiRequest(`orders/detail?id=${orderId}`);
    if (result && result.success) {
        const order = result.data;
        
        // Render modal/detail view
        let itemsHtml = order.items.map(item => `
            <div style="padding:8px;border-bottom:1px solid #eee;">
                <strong>${item.product_name}</strong><br>
                Qty: ${item.quantity} x IDR ${item.price.toLocaleString('id-ID')} = 
                IDR ${(item.quantity * item.price).toLocaleString('id-ID')}
            </div>
        `).join('');
        
        let html = `
            <div style="padding:20px;">
                <h3>${order.order_number}</h3>
                <p><strong>Status:</strong> ${order.status}</p>
                <p><strong>Nama:</strong> ${order.name}</p>
                <p><strong>Telepon:</strong> ${order.phone}</p>
                <p><strong>Alamat:</strong> ${order.address}, ${order.city}</p>
                <p><strong>Total:</strong> IDR ${order.total_amount.toLocaleString('id-ID')}</p>
                <h4>Items:</h4>
                ${itemsHtml}
            </div>
        `;
        
        // Show in modal or alert
        alert(html.replace(/<[^>]*>/g, '\n'));
    }
}

// ════════════════ REVIEWS MANAGEMENT ════════════════
async function loadPendingReviews() {
    const result = await adminApiRequest('reviews/pending?limit=50&offset=0');
    if (result && result.success) {
        renderPendingReviews(result.data);
    }
}

function renderPendingReviews(reviews) {
    const el = document.getElementById('reviewsTable');
    if (!el) return;
    
    el.innerHTML = reviews.map(r => `
        <tr>
            <td>${r.product_name}</td>
            <td>${r.name}</td>
            <td>${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</td>
            <td style="max-width:300px;overflow:hidden;">${r.comment}</td>
            <td>
                <button class="btn-approve" onclick="approveReview(${r.id})">Approve</button>
                <button class="btn-reject" onclick="deleteReview(${r.id})">Reject</button>
            </td>
        </tr>
    `).join('');
}

async function approveReview(reviewId) {
    const result = await adminApiRequest(`reviews/approve?id=${reviewId}`, 'PUT');
    if (result && result.success) {
        showToast('Ulasan disetujui!');
        loadPendingReviews();
    }
}

async function deleteReview(reviewId) {
    if (!confirm('Hapus ulasan ini?')) return;
    
    const result = await adminApiRequest(`reviews/delete?id=${reviewId}`, 'DELETE');
    if (result && result.success) {
        showToast('Ulasan dihapus!');
        loadPendingReviews();
    }
}

// ════════════════ DASHBOARD STATS ════════════════
async function loadDashboardStats() {
    // Get pending orders count
    const ordersResult = await adminApiRequest('orders/all?status=proses&limit=1');
    const pendingCount = ordersResult?.count || 0;
    
    // Get pending reviews count
    const reviewsResult = await adminApiRequest('reviews/pending?limit=1');
    const reviewsCount = reviewsResult?.count || 0;
    
    // Update dashboard
    if (document.getElementById('pendingOrders')) {
        document.getElementById('pendingOrders').textContent = pendingCount;
    }
    if (document.getElementById('pendingReviews')) {
        document.getElementById('pendingReviews').textContent = reviewsCount;
    }
}

// ════════════════ INITIALIZATION ════════════════
document.addEventListener('DOMContentLoaded', () => {
    // Check if admin is logged in
    if (!adminToken || !adminUser.id) {
        window.location.href = 'adminuser.html';
        return;
    }
    
    // Load initial data
    loadAllProducts();
    loadAllOrders();
    loadPendingReviews();
    loadDashboardStats();
    
    // Refresh data every 30 seconds
    setInterval(() => {
        loadDashboardStats();
    }, 30000);
});
