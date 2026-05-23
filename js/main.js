const products = [
  {id:1, name:'Cake Tape Original', price:47000, rating:4.5, tag:'all', img:'https://picsum.photos/seed/tape-original/400/300.jpg', desc:'Cake Tape original dengan cita rasa alami yang lembut dan legit. Teksturnya moist dan mudah dinikmati, sementara aroma tape yang pas dan tidak terlalu kuat menjadikannya favorit semua usia.'},
  {id:2, name:'Cake Tape Chocochips', price:50000, rating:4.7, tag:'trending', img:'https://picsum.photos/seed/tape-choco/400/300.jpg', desc:'Cake Tape lembut dengan taburan chocochips yang melimpah. Perpaduan manisnya coklat dengan aroma tape yang khas menciptakan harmoni rasa yang tak terlupakan.'},
  {id:3, name:'Cake Tape Cheese', price:50000, rating:4.9, tag:'best', img:'https://picsum.photos/seed/tape-cheese/400/300.jpg', desc:'Cake Tape lembut dengan sentuhan keju yang gurih dan ringan. Perpaduan manis alami tape dan gurihnya keju, teksturnya yang moist memberikan pengalaman rasa yang sempurna.'},
  {id:4, name:'Cake Tape Raisin', price:50000, rating:4.5, tag:'all', img:'https://picsum.photos/seed/tape-raisin/400/300.jpg', desc:'Cake Tape dengan tambahan kismis manis yang memperkaya cita rasa. Perpaduan manis alami tape dan tekstur kenyal kismis memberikan sensasi berbeda di setiap suapan.'},
  {id:5, name:'Cake Tape Choco Cheese', price:55000, rating:4.6, tag:'trending', img:'https://picsum.photos/seed/tape-chococheese/400/300.jpg', desc:'Perpaduan sempurna antara coklat dan keju dalam satu loyang Cake Tape. Manisnya coklat menyatu dengan gurihnya keju, menciptakan cita rasa yang kaya dan memanjakan lidah.'},
  {id:6, name:'Cake Tape Choco Raisin', price:55000, rating:4.5, tag:'trending', img:'https://picsum.photos/seed/tape-chocoraisin/400/300.jpg', desc:'Cake Tape lembut dengan perpaduan coklat dan kismis. Manisnya coklat berpadu dengan tekstur kenyal kismis, menghasilkan variasi rasa yang unik dan lezat.'},
  {id:7, name:'Cake Tape Raisin Cheese', price:58000, rating:4.7, tag:'best', img:'https://picsum.photos/seed/tape-raisincheese/400/300.jpg', desc:'Kombinasi tiga kebaikan dalam satu loyang: Cake Tape, keju gurih, dan kismis manis kenyal. Variasi paling lengkap untuk kamu yang suka perpaduan rasa beragam.'}
];

// Database ulasan (berisi contoh awal)
let reviewsDb = {
  1: [{name: "Rina", rating: 5, text: "Enak banget, wanginya pas dan teksturnya lembut banget!"}, {name: "Andi", rating: 4, text: "Rasa aslinya terasa, suka!"}],
  3: [{name: "Budi", rating: 5, text: "Kejunya beneran rich, recommended banget!"}],
  5: [{name: "Sari", rating: 4, text: "Choco dan cheese beneran balance, tp sedikit manis."}]
};

let cart = {};
let orders = [];
let currentProduct = null;
let selectedPayment = 'g';
let selectedDelivery = 'pickup';
let favorites = new Set();
let tempModalRating = 0; // Untuk rating di modal

const screenMap = {home:'shome', lo:'slo', si:'ssi', det:'sdet', cart:'scart', pay:'spay', suc:'ssc', pro:'spro', order:'sord'};
const navIds = { home:['nav-home','nav-home2','nav-home3'], cart:['nav-cart','nav-cart2','nav-cart3'], order:['nav-order','nav-order2','nav-order3'], pro:['nav-pro','nav-pro2','nav-pro3'] };

function goTo(key) {
  document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
  const el = document.getElementById(screenMap[key]);
  if (el) { el.classList.add('active'); el.scrollTop = 0; }
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  if(navIds[key]) navIds[key].forEach(id => document.getElementById(id).classList.add('active'));
  if (key === 'cart') renderCart();
  if (key === 'pay') renderPayTotal();
  if (key === 'order') renderOrders('all');
  updateBadge();
}

function showToast(msg) { const t = document.getElementById('toast'); t.textContent = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2200); }
function loginWithGoogle() { window.open('https://accounts.google.com/signin', '_blank'); goTo('home'); }

function renderMenuList(list) {
  const grid = document.getElementById('menuGrid');
  if (!list.length) { grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--tm);">Tidak ada menu</div>'; return; }
  grid.innerHTML = list.map(p => `
    <div class="mcard" onclick="openDetail(${p.id})">
      <div class="mcard-img"><img src="${p.img}" alt="${p.name}"></div>
      <div class="mcard-body">
        <div class="mcard-name">${p.name}</div>
        <div class="mcard-price">IDR ${p.price.toLocaleString('id-ID')}</div>
        <div class="mcard-footer">
          <div class="rating-chip"><svg width="12" height="12" viewBox="0 0 24 24" fill="#c9920b"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>${p.rating}</div>
          <button class="add-btn" onclick="event.stopPropagation();addToCart(${p.id})">+</button>
        </div>
      </div>
    </div>`).join('');
}

function filterMenu(tag, btn) { document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active')); btn.classList.add('active'); renderMenuList(tag === 'all' ? products : tag === 'trending' ? products.filter(p => p.tag === 'trending') : products.filter(p => p.tag === 'best' || p.rating >= 4.8)); }
function searchMenu(q) { renderMenuList(q ? products.filter(p => p.name.toLowerCase().includes(q.toLowerCase())) : products); }

function openDetail(id) {
  currentProduct = products.find(p => p.id === id);
  document.getElementById('detName').textContent = currentProduct.name;
  document.getElementById('detPrice').textContent = 'IDR ' + currentProduct.price.toLocaleString('id-ID');
  document.getElementById('detRating').textContent = currentProduct.rating;
  document.getElementById('detStars').textContent = '★'.repeat(Math.round(currentProduct.rating)) + '☆'.repeat(5 - Math.round(currentProduct.rating));
  document.getElementById('detReviews').textContent = '(' + Math.floor(currentProduct.rating * 23) + ' ulasan)';
  document.getElementById('detDesc').textContent = currentProduct.desc;
  document.getElementById('detImg').src = currentProduct.img;
  document.getElementById('favBtn').textContent = favorites.has(id) ? '♥' : '♡';
  document.getElementById('favBtn').style.color = favorites.has(id) ? '#e53e3e' : '';
  renderReviews(); // Render ulasan
  goTo('det');
}

function toggleFav() { if (!currentProduct) return; if (favorites.has(currentProduct.id)) { favorites.delete(currentProduct.id); document.getElementById('favBtn').textContent = '♡'; document.getElementById('favBtn').style.color = ''; } else { favorites.add(currentProduct.id); document.getElementById('favBtn').textContent = '♥'; document.getElementById('favBtn').style.color = '#e53e3e'; showToast('Ditambahkan ke favorit ❤️'); } }

// ════════════════ REVIEW SYSTEM ════════════════
function openReviewModal() {
  if(!currentProduct) return;
  document.getElementById('reviewModal').classList.add('show');
  document.getElementById('reviewProdName').textContent = currentProduct.name;
  document.getElementById('reviewName').value = '';
  document.getElementById('reviewText').value = '';
  tempModalRating = 0;
  document.querySelectorAll('.m-star-btn').forEach(s => s.classList.remove('lit'));
}

function closeReviewModal() { document.getElementById('reviewModal').classList.remove('show'); }

function setModalRating(n) {
  tempModalRating = n;
  document.querySelectorAll('.m-star-btn').forEach((s, i) => s.classList.toggle('lit', i < n));
}

function submitReview() {
  const name = document.getElementById('reviewName').value.trim() || 'Anonim';
  const text = document.getElementById('reviewText').value.trim();
  if(!text || tempModalRating === 0) { showToast('Mohon isi bintang dan ulasanmu'); return; }

  if(!reviewsDb[currentProduct.id]) reviewsDb[currentProduct.id] = [];
  reviewsDb[currentProduct.id].push({ name, rating: tempModalRating, text });

  closeReviewModal();
  showToast('Terima kasih atas ulasanmu! ⭐');
  renderReviews();
}

function renderReviews() {
  if(!currentProduct) return;
  const list = reviewsDb[currentProduct.id] || [];
  const el = document.getElementById('reviewList');
  if(!list.length) { el.innerHTML = '<div style="font-size:13px;color:var(--tm);padding-bottom:16px;">Belum ada ulasan. Jadilah yang pertama!</div>'; return; }
  
  el.innerHTML = list.map(r => `
    <div class="review-item">
      <div class="review-avatar">${r.name.charAt(0).toUpperCase()}</div>
      <div class="review-content">
        <div class="review-user">
          <span>${r.name}</span>
          <span class="review-user-stars">${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</span>
        </div>
        <div class="review-text">${r.text}</div>
      </div>
    </div>
  `).join('');
}

function addToCart(id) { cart[id] = (cart[id] || 0) + 1; updateBadge(); showToast('Ditambahkan ke keranjang 🛒'); }
function addToCartFromDetail() { if (currentProduct) { addToCart(currentProduct.id); goTo('cart'); } }
function updateBadge() { const total = Object.values(cart).reduce((a, b) => a + b, 0); ['cbadge','cbadge2','cbadge3'].forEach(id => { const b = document.getElementById(id); if(b) { if (total > 0) { b.style.display = 'flex'; b.textContent = total; } else b.style.display = 'none'; } }); }

function renderCart() {
  const listEl = document.getElementById('cartItems'); const sumEl = document.getElementById('cartSummary'); const keys = Object.keys(cart).filter(k => cart[k] > 0);
  if (!keys.length) { listEl.innerHTML = '<div style="text-align:center;padding:60px 20px;color:var(--tm);font-style:italic;">Keranjang masih kosong 🛒</div>'; sumEl.innerHTML = ''; return; }
  listEl.innerHTML = keys.map(k => { const p = products.find(pr => pr.id == k); return `<div class="cart-item"><div class="cart-img"><img src="${p.img}" alt="${p.name}"></div><div class="cart-info"><div class="cart-name">${p.name}</div><div class="cart-price">IDR ${p.price.toLocaleString('id-ID')}</div><div class="qty-ctrl"><button class="qty-btn" onclick="changeQty(${k},-1)">−</button><span class="qty-num">${cart[k]}</span><button class="qty-btn" onclick="changeQty(${k},1)">+</button></div></div></div>`; }).join('');
  const subtotal = keys.reduce((s, k) => s + (products.find(p => p.id == k).price * cart[k]), 0); const ship = selectedDelivery !== 'pickup' ? 5000 : 0;
  sumEl.innerHTML = `<div class="cart-summary"><div class="sum-row"><span>Subtotal</span><span>IDR ${subtotal.toLocaleString('id-ID')}</span></div><div class="sum-row"><span>Ongkir</span><span>${ship > 0 ? 'IDR '+ship.toLocaleString('id-ID') : 'Gratis'}</span></div><div class="sum-row total"><span>Total</span><span>IDR ${(subtotal+ship).toLocaleString('id-ID')}</span></div><button class="btn-primary" onclick="goTo('pay')">Checkout →</button></div>`;
}

function changeQty(id, d) { cart[id] = Math.max(0, (cart[id] || 0) + d); if (!cart[id]) delete cart[id]; renderCart(); updateBadge(); }
function selectPayment(t) { selectedPayment = t; ['g','d','o','q'].forEach(x => { document.getElementById('p'+x).classList.toggle('selected', x===t); document.getElementById('r'+x).classList.toggle('checked', x===t); }); }
function selectDelivery(t) { selectedDelivery = t; const ids = ['dpick','dg','dh','dsf']; const rids = ['rdpick','rdg','rdh','rdsf']; const vals = ['pickup','gj','gr','sf']; vals.forEach((x, i) => { document.getElementById(ids[i]).classList.toggle('selected', x===t); document.getElementById(rids[i]).classList.toggle('checked', x===t); }); renderPayTotal(); }

function renderPayTotal() {
  const keys = Object.keys(cart).filter(k => cart[k] > 0); const sub = keys.reduce((s,k) => s + (products.find(p => p.id == k).price * cart[k]), 0);
  const ship = selectedDelivery !== 'pickup' ? 5000 : 0;
  document.getElementById('paySub').textContent = 'IDR ' + sub.toLocaleString('id-ID');
  document.getElementById('payShip').textContent = ship > 0 ? 'IDR ' + ship.toLocaleString('id-ID') : 'Gratis';
  document.getElementById('payTotal').textContent = 'IDR ' + (sub+ship).toLocaleString('id-ID');
}

function processCheckout() {
  const keys = Object.keys(cart).filter(k => cart[k] > 0); if(!keys.length) { showToast("Keranjang kosong!"); return; }
  const sub = keys.reduce((s,k) => s + (products.find(p => p.id == k).price * cart[k]), 0); const ship = selectedDelivery !== 'pickup' ? 5000 : 0; const total = sub + ship;
  const payLabels = {g:'GoPay', d:'Dana', o:'OVO', q:'QRIS'}; const delLabels = {pickup:'Ambil Sendiri', gj:'GoFood', gr:'GrabFood', sf:'ShopeeFood'};
  orders.unshift({ id: 'LYN-' + Date.now(), date: new Date().toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' }), status: 'proses', items: keys.map(k => ({ pid: parseInt(k), qty: cart[k] })), total: total, deliveryMethod: delLabels[selectedDelivery], payMethod: payLabels[selectedPayment] });
  document.getElementById('sucId').textContent = orders[0].id; document.getElementById('sucPayMethod').textContent = orders[0].payMethod; document.getElementById('sucDelMethod').textContent = orders[0].deliveryMethod; document.getElementById('sucTotal').textContent = 'IDR ' + total.toLocaleString('id-ID');
  cart = {}; updateBadge(); goTo('suc');
}

function rateStar(n) { document.querySelectorAll('.star-rating .star-btn').forEach((s, i) => s.classList.toggle('lit', i < n)); }

function renderOrders(filter) {
  const listEl = document.getElementById('orderList'); const filtered = filter === 'all' ? orders : orders.filter(o => o.status === filter);
  if(!filtered.length) { listEl.innerHTML = '<div style="text-align:center;padding:40px;color:var(--tm);font-style:italic;">Belum ada pesanan</div>'; return; }
  listEl.innerHTML = filtered.map((o, idx) => {
    const statusText = {proses:'Diproses', kirim:'Dikirim', selesai:'Selesai', batal:'Dibatalkan'}[o.status];
    const itemsHtml = o.items.map(i => { const p = products.find(pr => pr.id === i.pid); return `<div class="oc-item"><div class="oc-item-img"><img src="${p.img}" alt=""></div><div class="oc-item-info"><div class="oc-item-name">${p.name}</div><div class="oc-item-qty">${i.qty}x IDR ${p.price.toLocaleString('id-ID')}</div></div></div>`; }).join('');
    return `<div class="order-card"><div class="oc-head"><div><div class="oc-id">${o.id}</div><div class="oc-date">${o.date}</div></div><div class="oc-status ${o.status}">${statusText}</div></div><div class="oc-body">${itemsHtml}</div><div class="oc-foot"><span class="oc-total-price">IDR ${o.total.toLocaleString('id-ID')}</span>${o.status==='selesai'?`<button class="btn-reorder" onclick="reorder(${idx})">Pesan Lagi</button>`:''}</div></div>`;
  }).join('');
}

function filterOrder(filter, btn) { document.querySelectorAll('.order-tab').forEach(t => t.classList.remove('active')); btn.classList.add('active'); renderOrders(filter); }
function reorder(index) { const o = orders[index]; if(!o) return; o.items.forEach(item => { cart[item.pid] = (cart[item.pid] || 0) + item.qty; }); updateBadge(); showToast('Ditambahkan ke keranjang 🛒'); goTo('cart'); }

function changeAvatar(e) { const file = e.target.files[0]; if (!file) return; const reader = new FileReader(); reader.onload = ev => { document.querySelector('.pro-avatar').innerHTML = `<img src="${ev.target.result}" alt="avatar"><div class="pro-edit-overlay"><svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>Ganti</div>`; showToast('Foto profil diubah! 📸'); }; reader.readAsDataURL(file); }
function saveProfile() { const name = document.getElementById('proName').value.trim(); if (name) document.getElementById('proDisplayName').textContent = name; showToast('Profil disimpan! ✅'); }

renderMenuList(products);
