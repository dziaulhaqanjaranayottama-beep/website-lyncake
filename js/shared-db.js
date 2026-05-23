/**
 * SHARED DATABASE SYSTEM
 * Menghubungkan data antara user (index.html) dan admin (lyncakes-admin.html)
 * Menggunakan localStorage untuk penyimpanan data real-time
 */

class LynCakesDB {
  constructor() {
    this.initDatabase();
    this.setupEventListeners();
  }

  initDatabase() {
    // Inisialisasi data default jika belum ada
    if (!localStorage.getItem('lyncakes_products')) {
      localStorage.setItem('lyncakes_products', JSON.stringify([
        {id:1, name:'Cake Tape Original', price:47000, rating:4.5, tag:'all', img:'./img/Cake tape original.jpg', desc:'Cake Tape original mengandalkan cita rasa alami yang lembut dan legit tanpa tambahan rasa lain.', status:'active'},
        {id:2, name:'Cake Tape Chocochips', price:50000, rating:4.7, tag:'trending', img:'./img/Cake tape cokocip.jpg', desc:'Cake Tape lembut dengan perpaduan coklat dan keju yang pas.', status:'active'},
        {id:3, name:'Cake Tape Cheese', price:50000, rating:4.9, tag:'best', img:'./img/Cake tape cheese.jpg', desc:'Cake Tape lembut dengan sentuhan keju yang gurih dan ringan.', status:'active'},
        {id:4, name:'Cake Tape Raisin', price:50000, rating:4.5, tag:'all', img:'./img/Cake tape raisin.jpg', desc:'Cake Tape dengan tambahan manis yang memuaskan cita rasa.', status:'active'},
        {id:5, name:'Cake Tape Choco Cheese', price:55000, rating:4.6, tag:'trending', img:'./img/Cake tape choco cheese.jpg', desc:'Perpaduan sempurna antara coklat dan keju dalam satu loyang.', status:'active'},
        {id:6, name:'Cake Tape Choco Raisin', price:55000, rating:4.5, tag:'trending', img:'./img/Cake tape choco raisin.jpg', desc:'Cake Tape lembut dengan perpaduan coklat dan kismis.', status:'active'},
        {id:7, name:'Cake Tape Raisin Cheese', price:58000, rating:4.7, tag:'best', img:'./img/Cake tape raisin cheese.jpg', desc:'Kombinasi tiga hadiah dalam satu loyang.', status:'active'}
      ]));
    }

    if (!localStorage.getItem('lyncakes_orders')) {
      localStorage.setItem('lyncakes_orders', JSON.stringify([]));
    }

    if (!localStorage.getItem('lyncakes_reviews')) {
      localStorage.setItem('lyncakes_reviews', JSON.stringify({}));
    }

    if (!localStorage.getItem('lyncakes_customers')) {
      localStorage.setItem('lyncakes_customers', JSON.stringify([]));
    }
  }

  setupEventListeners() {
    // Dengarkan perubahan dari tab lain
    window.addEventListener('storage', (e) => {
      if (e.key && e.key.startsWith('lyncakes_')) {
        window.dispatchEvent(new Event('lyncakes-data-changed'));
      }
    });
  }

  // ===== PRODUK =====
  getProducts() {
    return JSON.parse(localStorage.getItem('lyncakes_products') || '[]');
  }

  getProductById(id) {
    return this.getProducts().find(p => p.id == id);
  }

  addProduct(product) {
    const products = this.getProducts();
    product.id = Math.max(...products.map(p => p.id), 0) + 1;
    products.push(product);
    localStorage.setItem('lyncakes_products', JSON.stringify(products));
    this.notifyDataChange('products');
    return product;
  }

  updateProduct(id, data) {
    let products = this.getProducts();
    products = products.map(p => p.id == id ? {...p, ...data} : p);
    localStorage.setItem('lyncakes_products', JSON.stringify(products));
    this.notifyDataChange('products');
  }

  deleteProduct(id) {
    let products = this.getProducts();
    products = products.filter(p => p.id != id);
    localStorage.setItem('lyncakes_products', JSON.stringify(products));
    this.notifyDataChange('products');
  }

  // ===== PESANAN =====
  getOrders() {
    return JSON.parse(localStorage.getItem('lyncakes_orders') || '[]');
  }

  addOrder(order) {
    const orders = this.getOrders();
    const newOrder = {
      id: 'LYN-' + Date.now(),
      date: new Date().toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'}),
      status: 'proses',
      ...order,
      timestamp: Date.now()
    };
    orders.unshift(newOrder);
    localStorage.setItem('lyncakes_orders', JSON.stringify(orders));
    this.notifyDataChange('orders');
    return newOrder;
  }

  updateOrderStatus(orderId, status) {
    let orders = this.getOrders();
    orders = orders.map(o => o.id === orderId ? {...o, status} : o);
    localStorage.setItem('lyncakes_orders', JSON.stringify(orders));
    this.notifyDataChange('orders');
  }

  getPendingOrders() {
    return this.getOrders().filter(o => o.status === 'proses');
  }

  // ===== ULASAN =====
  getReviews() {
    return JSON.parse(localStorage.getItem('lyncakes_reviews') || '{}');
  }

  addReview(productId, review) {
    const reviews = this.getReviews();
    if (!reviews[productId]) reviews[productId] = [];
    reviews[productId].push({
      ...review,
      id: Date.now(),
      status: 'pending'
    });
    localStorage.setItem('lyncakes_reviews', JSON.stringify(reviews));
    this.notifyDataChange('reviews');
  }

  approveReview(productId, reviewId) {
    const reviews = this.getReviews();
    if (reviews[productId]) {
      reviews[productId] = reviews[productId].map(r => 
        r.id == reviewId ? {...r, status: 'approved'} : r
      );
      localStorage.setItem('lyncakes_reviews', JSON.stringify(reviews));
      this.notifyDataChange('reviews');
    }
  }

  deleteReview(productId, reviewId) {
    const reviews = this.getReviews();
    if (reviews[productId]) {
      reviews[productId] = reviews[productId].filter(r => r.id != reviewId);
      localStorage.setItem('lyncakes_reviews', JSON.stringify(reviews));
      this.notifyDataChange('reviews');
    }
  }

  getProductReviews(productId) {
    const reviews = this.getReviews();
    return (reviews[productId] || []).filter(r => r.status === 'approved');
  }

  getAllReviews() {
    const reviews = this.getReviews();
    let allReviews = [];
    for (let productId in reviews) {
      reviews[productId].forEach(r => {
        allReviews.push({...r, productId: parseInt(productId)});
      });
    }
    return allReviews;
  }

  // ===== PELANGGAN =====
  getCustomers() {
    return JSON.parse(localStorage.getItem('lyncakes_customers') || '[]');
  }

  addOrUpdateCustomer(customer) {
    let customers = this.getCustomers();
    const exists = customers.find(c => c.email === customer.email);
    if (exists) {
      customers = customers.map(c => c.email === customer.email ? 
        {...c, orders: (c.orders || 0) + (customer.orders || 1), total: (c.total || 0) + (customer.total || 0)} 
        : c);
    } else {
      customers.push({...customer, joined: new Date().toLocaleDateString('id-ID')});
    }
    localStorage.setItem('lyncakes_customers', JSON.stringify(customers));
    this.notifyDataChange('customers');
  }

  // ===== STATISTIK =====
  getStats() {
    const orders = this.getOrders();
    const customers = this.getCustomers();
    const completedOrders = orders.filter(o => o.status !== 'batal');
    
    return {
      revenue: completedOrders.reduce((sum, o) => sum + o.total, 0),
      totalOrders: orders.length,
      itemsSold: completedOrders.reduce((sum, o) => sum + (o.items || []).reduce((a, i) => a + i.qty, 0), 0),
      totalCustomers: customers.length,
      pendingOrders: orders.filter(o => o.status === 'proses').length,
      completedOrders: completedOrders.length
    };
  }

  // ===== NOTIFIKASI =====
  notifyDataChange(type) {
    const event = new CustomEvent('lyncakes-' + type + '-updated', {
      detail: { timestamp: Date.now() }
    });
    window.dispatchEvent(event);
  }

  // Setup listener untuk auto-refresh
  onDataChange(callback) {
    window.addEventListener('lyncakes-data-changed', callback);
  }
}

// Inisialisasi database global
const db = new LynCakesDB();

// Export untuk penggunaan di modul lain
if (typeof module !== 'undefined' && module.exports) {
  module.exports = LynCakesDB;
}
