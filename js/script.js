/**
 * ================================================
 *  UMKM Desa Rejomulyo – script.js
 *  Frontend logic: Auth, CRUD, Filter, Cart, Pagination, Upload
 * ================================================
 */

// ── State Global ────────────────────────────────────────────
let isAdmin = false;
let adminWa = '6282282516921';
let daftarProduk = [];
let produkTerfilter = [];
let produkAktif = null;  // produk yang dibuka di detail
let hapusProdukId = null;  // id produk yang akan dihapus
let daftarKategori = [];    // [{id, name}] dari API

// ── State Keranjang ──────────────────────────────────────────
let keranjang = []; // [{produk: {...}, qty: N}]
let hapusKategoriId   = null; // id kategori yang akan dihapus
let hapusKategoriNama = '';   // nama kategori yang akan dihapus
let editingKategoriId = null; // id kategori yang sedang di-edit (null = mode tambah)

// ── State Pagination ─────────────────────────────────────────
let halamanSekarang = 1;

// ── API Base URL ─────────────────────────────────────────────
const API = 'api.php';

/* ════════════════════════════════════════════════════════════
   HELPER FUNCTIONS
════════════════════════════════════════════════════════════ */

function formatRupiah(angka) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0,
  }).format(angka);
}

function animasiCounter(el, target, durasi = 700) {
  const mulai = performance.now();
  const step = (waktu) => {
    const progres = Math.min((waktu - mulai) / durasi, 1);
    const eased = 1 - Math.pow(1 - progres, 3);
    el.textContent = Math.round(eased * target);
    if (progres < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}

function debounce(fn, delay) {
  let timer;
  return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
}

// Normalisasi nomor WA di frontend
function normalisasiWA(wa) {
  wa = wa.replace(/\D/g, ''); // hapus non-digit
  if (!wa) return '';
  if (wa.startsWith('0')) wa = '62' + wa.slice(1);
  if (!wa.startsWith('62')) wa = '62' + wa;
  return wa;
}

// Toast notification
function tampilkanToast(pesan, tipe = 'success') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');

  const warna = {
    success: 'bg-green-500',
    error: 'bg-red-500',
    info: 'bg-blue-500',
    warning: 'bg-amber-500',
  }[tipe] || 'bg-gray-700';

  toast.className = `
    pointer-events-auto flex items-center gap-3 ${warna} text-white
    text-sm font-medium px-4 py-3 rounded-xl shadow-lg
    animate-slide-up max-w-xs
  `;
  toast.innerHTML = `
    <span class="text-base">${tipe === 'success' ? '✅' : tipe === 'error' ? '❌' : tipe === 'warning' ? '⚠️' : 'ℹ️'}</span>
    <span>${pesan}</span>
  `;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(-8px)'; toast.style.transition = '.3s'; setTimeout(() => toast.remove(), 300); }, 3000);
}

/* ════════════════════════════════════════════════════════════
   MODAL HELPERS
════════════════════════════════════════════════════════════ */

function bukaModal(id) {
  const el = document.getElementById(id);
  el.classList.remove('hidden');
  el.classList.add('flex');
  document.body.style.overflow = 'hidden';
}

function tutupModal(id) {
  const el = document.getElementById(id);
  el.classList.add('hidden');
  el.classList.remove('flex');
  // Cek apakah masih ada modal lain yang terbuka
  const anyOpen = document.querySelectorAll('.modal-overlay.flex');
  if (anyOpen.length === 0) document.body.style.overflow = '';
}

// Tutup modal jika klik overlay
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) tutupModal(overlay.id);
    });
  });

  // Escape key tutup modal terbuka
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.flex').forEach(m => tutupModal(m.id));
    }
  });
});

/* ════════════════════════════════════════════════════════════
   AUTH: LOGIN / LOGOUT
════════════════════════════════════════════════════════════ */

async function cekStatusAuth() {
  try {
    const res = await fetch(`${API}?action=check_auth`);
    const json = await res.json();
    if (json.success) {
      isAdmin = json.data.is_admin;
      adminWa = json.data.admin_wa || adminWa;
      updateUIAuth();
    }
  } catch (e) {
    console.error('Gagal cek auth:', e);
  }
}

function updateUIAuth() {
  const badge = document.getElementById('admin-badge');
  const btnAuth = document.getElementById('btn-auth');
  const authLabel = document.getElementById('auth-label');
  const adminToolbar = document.getElementById('admin-toolbar');
  const userAddBtn = document.getElementById('user-add-btn-wrap');

  if (isAdmin) {
    badge.classList.remove('hidden');
    badge.classList.add('inline-flex');
    authLabel.textContent = 'Logout';
    btnAuth.classList.replace('bg-gray-800', 'bg-red-600');
    btnAuth.classList.replace('hover:bg-gray-900', 'hover:bg-red-700');
    adminToolbar.classList.remove('hidden');
    adminToolbar.classList.add('flex');
    userAddBtn.classList.add('hidden');
  } else {
    badge.classList.add('hidden');
    badge.classList.remove('inline-flex');
    authLabel.textContent = 'Login Admin';
    btnAuth.classList.replace('bg-red-600', 'bg-gray-800');
    btnAuth.classList.replace('hover:bg-red-700', 'hover:bg-gray-900');
    adminToolbar.classList.add('hidden');
    adminToolbar.classList.remove('flex');
    userAddBtn.classList.remove('hidden');
  }

  // Update WA link modal user
  const waLink = document.getElementById('user-info-wa-btn');
  if (waLink) {
    const pesan = encodeURIComponent('Halo Admin UMKM Desa Rejomulyo, saya ingin mendaftarkan produk saya ke katalog. 🙏');
    waLink.href = `https://wa.me/${normalisasiWA(adminWa)}?text=${pesan}`;
  }
}

function toggleAuth() {
  if (isAdmin) {
    submitLogout();
  } else {
    bukaModal('modal-login');
    setTimeout(() => document.getElementById('login-username').focus(), 100);
  }
}

async function submitLogin(e) {
  e.preventDefault();
  const username = document.getElementById('login-username').value.trim();
  const password = document.getElementById('login-password').value;
  const errorEl = document.getElementById('login-error');
  const spinner = document.getElementById('login-spinner');
  const btnText = document.getElementById('login-btn-text');

  errorEl.classList.add('hidden');
  spinner.classList.remove('hidden');
  btnText.textContent = 'Memproses...';

  try {
    const res = await fetch(`${API}?action=login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username, password }),
    });
    const json = await res.json();

    if (json.success) {
      isAdmin = true;
      updateUIAuth();
      tutupModal('modal-login');
      tampilkanToast('Login berhasil! Selamat datang, Admin 👋', 'success');
      renderProduk(produkTerfilter);
    } else {
      errorEl.textContent = json.message || 'Login gagal.';
      errorEl.classList.remove('hidden');
    }
  } catch (err) {
    errorEl.textContent = 'Koneksi gagal. Pastikan server PHP berjalan.';
    errorEl.classList.remove('hidden');
  } finally {
    spinner.classList.add('hidden');
    btnText.textContent = 'Masuk';
  }
}

async function submitLogout() {
  try {
    await fetch(`${API}?action=logout`, { method: 'POST' });
  } catch (e) { }
  isAdmin = false;
  updateUIAuth();
  renderProduk(produkTerfilter);
  tampilkanToast('Berhasil logout.', 'info');
}

function togglePassword() {
  const input = document.getElementById('login-password');
  input.type = input.type === 'password' ? 'text' : 'password';
}

/* ════════════════════════════════════════════════════════════
   KERANJANG BELANJA
════════════════════════════════════════════════════════════ */

function tambahKeKeranjang(id, qty = 1) {
  const produk = daftarProduk.find(p => p.id === id);
  if (!produk) return;

  const existing = keranjang.find(item => item.produk.id === id);
  if (existing) {
    existing.qty += qty;
  } else {
    keranjang.push({ produk, qty });
  }

  updateBadgeKeranjang();
  animasiBadge();
  tampilkanToast(`${produk.name} ditambahkan ke keranjang 🛒`, 'success');
}

function updateBadgeKeranjang() {
  const badge = document.getElementById('cart-badge');
  const total = keranjang.reduce((sum, item) => sum + item.qty, 0);
  if (total > 0) {
    badge.textContent = total > 99 ? '99+' : total;
    badge.classList.remove('hidden');
    badge.classList.add('flex');
  } else {
    badge.classList.add('hidden');
    badge.classList.remove('flex');
  }
}

function animasiBadge() {
  const badge = document.getElementById('cart-badge');
  badge.classList.add('cart-badge-bounce');
  setTimeout(() => badge.classList.remove('cart-badge-bounce'), 400);
}

function bukaModalKeranjang() {
  renderKeranjang();
  bukaModal('modal-keranjang');
}

function renderKeranjang() {
  const list = document.getElementById('keranjang-list');
  const empty = document.getElementById('keranjang-empty');
  const footer = document.getElementById('keranjang-footer');
  const subtitle = document.getElementById('keranjang-subtitle');
  const totalEl = document.getElementById('keranjang-total');

  const totalItem = keranjang.reduce((s, i) => s + i.qty, 0);
  const totalHarga = keranjang.reduce((s, i) => s + i.produk.price * i.qty, 0);

  subtitle.textContent = `${totalItem} produk dipilih`;
  totalEl.textContent = formatRupiah(totalHarga);

  if (keranjang.length === 0) {
    list.innerHTML = '';
    empty.classList.remove('hidden');
    empty.classList.add('flex');
    footer.classList.add('hidden');
    return;
  }

  empty.classList.add('hidden');
  empty.classList.remove('flex');
  footer.classList.remove('hidden');

  list.innerHTML = keranjang.map(item => {
    const img = item.produk.image_url
      ? (item.produk.image_url.startsWith('assets/') ? item.produk.image_url : item.produk.image_url)
      : 'https://placehold.co/80x80/fef3c7/d97706?text=Produk';
    const subtotal = formatRupiah(item.produk.price * item.qty);
    const isChecked = item.selected ? 'checked' : '';
    return `
      <div class="cart-item flex items-center gap-3 bg-gray-50 rounded-2xl p-3 transition" data-id="${item.produk.id}">
        <!-- Checkbox seleksi -->
        <label class="flex items-center cursor-pointer shrink-0">
          <input type="checkbox" ${isChecked}
            class="cart-item-check w-4 h-4 rounded accent-primary-500 cursor-pointer"
            data-id="${item.produk.id}"
            onchange="toggleSeleksiItem(${item.produk.id}, this.checked)" />
        </label>
        <img src="${img}" alt="${item.produk.name}"
          class="w-16 h-16 rounded-xl object-cover shrink-0 border border-gray-200"
          onerror="this.src='https://placehold.co/80x80/fef3c7/d97706?text=Produk'" />
        <div class="flex-1 min-w-0">
          <p class="font-semibold text-gray-800 text-sm leading-tight line-clamp-1">${item.produk.name}</p>
          <p class="text-primary-600 text-xs font-bold mt-0.5">${formatRupiah(item.produk.price)}</p>
          <p class="text-gray-400 text-xs">${item.produk.seller}</p>
        </div>
        <div class="flex flex-col items-end gap-2 shrink-0">
          <!-- Kontrol qty -->
          <div class="flex items-center gap-1.5">
            <button onclick="ubahQtyKeranjang(${item.produk.id}, -1)"
              class="w-7 h-7 bg-gray-200 hover:bg-red-100 hover:text-red-600 rounded-lg flex items-center justify-center text-gray-600 font-bold text-sm transition">−</button>
            <span class="w-7 text-center font-bold text-sm text-gray-800">${item.qty}</span>
            <button onclick="ubahQtyKeranjang(${item.produk.id}, 1)"
              class="w-7 h-7 bg-gray-200 hover:bg-primary-100 hover:text-primary-700 rounded-lg flex items-center justify-center text-gray-600 font-bold text-sm transition">+</button>
          </div>
          <!-- Subtotal & hapus -->
          <div class="flex items-center gap-2">
            <span class="text-xs font-semibold text-gray-700">${subtotal}</span>
            <button onclick="hapusDariKeranjang(${item.produk.id})"
              class="w-6 h-6 bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-600 rounded-lg flex items-center justify-center transition text-xs">✕</button>
          </div>
        </div>
      </div>
    `;
  }).join('');

  // Update tombol hapus terpilih
  updateTombolTerpilih();
}

function ubahQtyKeranjang(id, delta) {
  const item = keranjang.find(i => i.produk.id === id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) {
    keranjang = keranjang.filter(i => i.produk.id !== id);
  }
  updateBadgeKeranjang();
  renderKeranjang();
}

function hapusDariKeranjang(id) {
  keranjang = keranjang.filter(i => i.produk.id !== id);
  updateBadgeKeranjang();
  renderKeranjang();
}

function kosongkanKeranjang() {
  keranjang = [];
  updateBadgeKeranjang();
  renderKeranjang();
}

// Seleksi item keranjang
function toggleSeleksiItem(id, checked) {
  const item = keranjang.find(i => i.produk.id === id);
  if (item) item.selected = checked;
  updateTombolTerpilih();
  // Update total berdasarkan seleksi
  const terpilih = keranjang.filter(i => i.selected);
  const totalEl = document.getElementById('keranjang-total');
  const subtitle = document.getElementById('keranjang-subtitle');
  if (terpilih.length > 0) {
    const totalHarga = terpilih.reduce((s, i) => s + i.produk.price * i.qty, 0);
    const totalItem = terpilih.reduce((s, i) => s + i.qty, 0);
    totalEl.textContent = formatRupiah(totalHarga);
    subtitle.textContent = `${totalItem} produk dipilih`;
  } else {
    // Tidak ada yang dipilih: tampilkan semua
    const totalHarga = keranjang.reduce((s, i) => s + i.produk.price * i.qty, 0);
    const totalItem = keranjang.reduce((s, i) => s + i.qty, 0);
    totalEl.textContent = formatRupiah(totalHarga);
    subtitle.textContent = `${totalItem} produk`;
  }
}

function updateTombolTerpilih() {
  const btnHapusTerpilih = document.getElementById('btn-hapus-terpilih');
  const terpilih = keranjang.filter(i => i.selected);
  if (btnHapusTerpilih) {
    if (terpilih.length > 0) {
      btnHapusTerpilih.classList.remove('hidden');
      btnHapusTerpilih.textContent = `Hapus (${terpilih.length})`;
    } else {
      btnHapusTerpilih.classList.add('hidden');
    }
  }
}

function hapusTerpilih() {
  const terpilih = keranjang.filter(i => i.selected);
  if (terpilih.length === 0) return;
  keranjang = keranjang.filter(i => !i.selected);
  updateBadgeKeranjang();
  renderKeranjang();
  tampilkanToast(`${terpilih.length} produk dihapus dari keranjang`, 'info');
}

function checkoutViaWA() {
  // Jika ada item yang dipilih, checkout hanya item terpilih
  const terpilih = keranjang.filter(i => i.selected);
  const itemUntukCheckout = terpilih.length > 0 ? terpilih : keranjang;

  if (itemUntukCheckout.length === 0) return;

  // ── Validasi nama pembeli ───────────────────────────────────
  const nama = document.getElementById('keranjang-nama').value.trim();
  if (!nama) {
    const inp = document.getElementById('keranjang-nama');
    inp.focus();
    inp.classList.add('ring-2', 'ring-red-400', 'border-red-400');
    setTimeout(() => inp.classList.remove('ring-2', 'ring-red-400', 'border-red-400'), 2000);
    tampilkanToast('Masukkan nama Anda terlebih dahulu', 'warning');
    return;
  }

  // ── Deteksi multi-vendor: cek nomor WA unik dalam item checkout ──
  const grupVendor = {}; // { waNumber: [item, ...] }
  itemUntukCheckout.forEach(item => {
    const wa = normalisasiWA(item.produk.whatsapp_link || '') || '__admin__';
    if (!grupVendor[wa]) grupVendor[wa] = [];
    grupVendor[wa].push(item);
  });

  const jumlahVendor = Object.keys(grupVendor).length;

  if (jumlahVendor > 1) {
    // Ada lebih dari 1 vendor → tampilkan modal konflik
    tampilkanModalVendorKonflik(grupVendor, nama);
    return;
  }

  // ── Single vendor: lanjutkan checkout normal ────────────────────
  kirimPesanWA(itemUntukCheckout, nama);
}

/**
 * Tampilkan modal konflik vendor dengan daftar grup per penjual
 */
function tampilkanModalVendorKonflik(grupVendor, nama) {
  const container = document.getElementById('vendor-konflik-list');
  if (!container) return;

  // Simpan nama pembeli ke data modal untuk dipakai saat checkout per-vendor
  document.getElementById('modal-vendor-konflik').dataset.namaPembeli = nama;

  let html = '';
  let vendorIdx = 0;
  for (const [wa, items] of Object.entries(grupVendor)) {
    vendorIdx++;
    const seller  = items[0].produk.seller;
    const subtotal = items.reduce((s, i) => s + i.produk.price * i.qty, 0);
    const waDisplay = wa === '__admin__' ? 'Admin UMKM' : `+${wa}`;

    html += `
      <div class="vendor-konflik-card rounded-2xl border border-gray-200 overflow-hidden mb-3">
        <!-- Header vendor -->
        <div class="flex items-center justify-between bg-gray-50 px-4 py-3">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
              <span class="text-primary-700 font-bold text-xs">${vendorIdx}</span>
            </div>
            <div>
              <p class="font-semibold text-gray-800 text-sm">${seller}</p>
              <p class="text-xs text-gray-400">${waDisplay} &middot; ${items.length} produk</p>
            </div>
          </div>
          <button
            onclick="checkoutSatuVendor('${wa}', this)"
            class="checkout-vendor-btn inline-flex items-center gap-1.5 bg-wa hover:bg-wa-dark text-white text-xs font-bold px-3 py-2 rounded-xl transition-all shadow-sm shadow-wa/25">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Pesan
          </button>
        </div>
        <!-- Daftar produk vendor -->
        <div class="divide-y divide-gray-100">
          ${items.map(item => `
            <div class="flex items-center gap-3 px-4 py-2.5">
              <img src="${item.produk.image_url || 'https://placehold.co/40x40/fef3c7/d97706?text=P'}" alt="${item.produk.name}"
                class="w-9 h-9 rounded-lg object-cover shrink-0 border border-gray-100"
                onerror="this.src='https://placehold.co/40x40/fef3c7/d97706?text=P'" />
              <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-800 line-clamp-1">${item.produk.name}</p>
                <p class="text-xs text-gray-400">${item.qty} pcs &times; ${formatRupiah(item.produk.price)}</p>
              </div>
              <p class="text-xs font-bold text-primary-600 shrink-0">${formatRupiah(item.produk.price * item.qty)}</p>
            </div>
          `).join('')}
        </div>
        <!-- Subtotal vendor -->
        <div class="flex justify-end bg-gray-50 px-4 py-2 border-t border-gray-100">
          <span class="text-xs text-gray-500">Subtotal: </span>
          <span class="text-xs font-bold text-gray-800 ml-1">${formatRupiah(subtotal)}</span>
        </div>
      </div>
    `;
  }

  container.innerHTML = html;
  bukaModal('modal-vendor-konflik');
}

// Referensi grup vendor saat modal konflik terbuka (untuk aksi checkout per-vendor)
let _grupVendorAktif = {};

/**
 * Checkout hanya untuk 1 vendor tertentu (dipanggil dari tombol di modal konflik)
 */
function checkoutSatuVendor(waKey, btnEl) {
  const nama = document.getElementById('modal-vendor-konflik').dataset.namaPembeli || '';

  // Ambil kembali grup dari keranjang aktif
  const terpilih = keranjang.filter(i => i.selected);
  const sumber   = terpilih.length > 0 ? terpilih : keranjang;

  const itemsVendor = sumber.filter(item => {
    const wa = normalisasiWA(item.produk.whatsapp_link || '') || '__admin__';
    return wa === waKey;
  });

  if (itemsVendor.length === 0) return;

  // Animasi tombol
  if (btnEl) {
    btnEl.disabled = true;
    btnEl.innerHTML = `<svg class="animate-spin w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Membuka...`;
    setTimeout(() => {
      btnEl.disabled = false;
      btnEl.innerHTML = `<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg> Pesan`;
    }, 2000);
  }

  kirimPesanWA(itemsVendor, nama);
}

/**
 * Susun pesan WA dan buka link untuk item checkout
 */
function kirimPesanWA(items, nama) {
  const totalHarga = items.reduce((s, i) => s + i.produk.price * i.qty, 0);

  let pesan = `Halo! 👋\n\n`;
  pesan += `Saya *${nama}* ingin memesan:\n\n`;

  items.forEach((item, idx) => {
    pesan += `${idx + 1}. *${item.produk.name}*\n`;
    pesan += `   📦 ${item.qty} pcs × ${formatRupiah(item.produk.price)}\n`;
    pesan += `   👤 Penjual: ${item.produk.seller}\n`;
    pesan += `   💰 Subtotal: ${formatRupiah(item.produk.price * item.qty)}\n\n`;
  });

  pesan += `━━━━━━━━━━━━━━━━━\n`;
  pesan += `💳 *Total: ${formatRupiah(totalHarga)}*\n\n`;
  pesan += `Mohon konfirmasi ketersediaan dan info pembayaran. Terima kasih! 🙏`;

  const waPenjual = normalisasiWA(items[0].produk.whatsapp_link || adminWa);
  window.open(`https://wa.me/${waPenjual}?text=${encodeURIComponent(pesan)}`, '_blank', 'noopener,noreferrer');
}

/* ════════════════════════════════════════════════════════════
   PAGINATION
════════════════════════════════════════════════════════════ */

function hitungItemPerHalaman() {
  const w = window.innerWidth;
  if (w >= 1024) return 12; // lg: 4 col × 3 baris
  if (w >= 768) return 9;  // md: 3 col × 3 baris
  return 6;                 // sm: 2 col × 3 baris
}

function renderPagination(total, halaman) {
  const container = document.getElementById('pagination-container');
  const ipp = hitungItemPerHalaman();
  const totalHalaman = Math.ceil(total / ipp);

  if (totalHalaman <= 1) {
    container.classList.add('hidden');
    return;
  }

  container.classList.remove('hidden');

  let html = '';

  // Tombol Prev
  html += `<button
    onclick="gantiHalaman(${halaman - 1})"
    ${halaman <= 1 ? 'disabled' : ''}
    class="pagination-btn ${halaman <= 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300'}">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
  </button>`;

  // Tombol halaman
  const range = [];
  const delta = 2;
  for (let i = Math.max(1, halaman - delta); i <= Math.min(totalHalaman, halaman + delta); i++) {
    range.push(i);
  }
  // Tambah "..." dan halaman pertama/terakhir jika perlu
  if (range[0] > 1) {
    html += `<button onclick="gantiHalaman(1)" class="pagination-btn hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300">1</button>`;
    if (range[0] > 2) html += `<span class="pagination-ellipsis">...</span>`;
  }
  range.forEach(i => {
    html += `<button onclick="gantiHalaman(${i})"
      class="pagination-btn ${i === halaman ? 'pagination-active' : 'hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300'}">${i}</button>`;
  });
  if (range[range.length - 1] < totalHalaman) {
    if (range[range.length - 1] < totalHalaman - 1) html += `<span class="pagination-ellipsis">...</span>`;
    html += `<button onclick="gantiHalaman(${totalHalaman})" class="pagination-btn hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300">${totalHalaman}</button>`;
  }

  // Tombol Next
  html += `<button
    onclick="gantiHalaman(${halaman + 1})"
    ${halaman >= totalHalaman ? 'disabled' : ''}
    class="pagination-btn ${halaman >= totalHalaman ? 'opacity-40 cursor-not-allowed' : 'hover:bg-primary-50 hover:text-primary-700 hover:border-primary-300'}">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
  </button>`;

  container.innerHTML = html;
}

function gantiHalaman(halaman) {
  const ipp = hitungItemPerHalaman();
  const totalHalaman = Math.ceil(produkTerfilter.length / ipp);
  if (halaman < 1 || halaman > totalHalaman) return;
  halamanSekarang = halaman;
  renderProduk(produkTerfilter);
  // Scroll ke atas katalog
  document.getElementById('katalog').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* ════════════════════════════════════════════════════════════
   PRODUK: FETCH & RENDER
════════════════════════════════════════════════════════════ */

async function fetchProduk(params = {}) {
  tampilkanSkeleton();

  const queryStr = new URLSearchParams({
    action: 'get_products',
    category: params.category || '',
    search: params.search || '',
    sort: params.sort || 'default',
  }).toString();

  try {
    const res = await fetch(`${API}?${queryStr}`);
    const json = await res.json();

    if (!json.success) throw new Error(json.message);

    daftarProduk = json.data.products;
    produkTerfilter = [...daftarProduk];

    // Update kategori dropdown
    updateKategoriDropdown(json.data.categories);

    // Update stats hero
    const kategoriUnik = json.data.categories.length;
    const totalEl = document.getElementById('stat-total');
    const katEl = document.getElementById('stat-kategori');
    animasiCounter(totalEl, json.data.total);
    animasiCounter(katEl, kategoriUnik);

    halamanSekarang = 1;
    hideSkeleton();
    renderProduk(daftarProduk);
  } catch (err) {
    hideSkeleton();
    document.getElementById('empty-state').classList.remove('hidden');
    document.getElementById('empty-state').classList.add('flex');
    document.getElementById('product-grid').classList.add('hidden');
    console.error('Gagal fetch produk:', err);
    tampilkanToast('Gagal memuat produk. ' + err.message, 'error');
  }
}

function tampilkanSkeleton() {
  const skeleton = document.getElementById('skeleton-grid');
  const grid = document.getElementById('product-grid');
  skeleton.classList.remove('hidden');
  grid.classList.add('hidden');
  document.getElementById('empty-state').classList.add('hidden');
  document.getElementById('empty-state').classList.remove('flex');
  document.getElementById('pagination-container').classList.add('hidden');

  skeleton.innerHTML = Array.from({ length: 8 }).map(() => `
    <div class="bg-white rounded-2xl shadow-card overflow-hidden border border-gray-100">
      <div class="skeleton h-44 sm:h-48 w-full"></div>
      <div class="p-4 space-y-3">
        <div class="skeleton h-4 w-3/4 rounded-lg"></div>
        <div class="skeleton h-5 w-1/2 rounded-lg"></div>
        <div class="skeleton h-3 w-full rounded-lg"></div>
        <div class="skeleton h-10 w-full rounded-xl mt-2"></div>
      </div>
    </div>
  `).join('');
}

function hideSkeleton() {
  document.getElementById('skeleton-grid').classList.add('hidden');
  document.getElementById('product-grid').classList.remove('hidden');
}

function updateKategoriDropdown(kategoriList) {
  // Update dropdown filter halaman utama
  const select = document.getElementById('filter-kategori');
  const current = select.value;
  select.innerHTML = '<option value="">Semua Kategori</option>';
  kategoriList.forEach(kat => {
    const opt = document.createElement('option');
    opt.value = kat; opt.textContent = kat;
    if (kat === current) opt.selected = true;
    select.appendChild(opt);
  });

  // Update select dropdown di form produk
  const fpCategory = document.getElementById('fp-category');
  if (fpCategory) {
    const currentVal = fpCategory.value;
    fpCategory.innerHTML = '<option value="">-- Pilih Kategori --</option>';
    kategoriList.forEach(kat => {
      const opt = document.createElement('option');
      opt.value = kat; opt.textContent = kat;
      if (kat === currentVal) opt.selected = true;
      fpCategory.appendChild(opt);
    });
  }
}

// ── Render kartu produk ──────────────────────────────────────
function renderProduk(daftar) {
  const grid = document.getElementById('product-grid');
  const emptyEl = document.getElementById('empty-state');
  const countEl = document.getElementById('result-count');

  grid.innerHTML = '';

  if (daftar.length === 0) {
    emptyEl.classList.remove('hidden');
    emptyEl.classList.add('flex');
    countEl.textContent = '0 produk';
    document.getElementById('pagination-container').classList.add('hidden');
    return;
  }

  emptyEl.classList.add('hidden');
  emptyEl.classList.remove('flex');
  countEl.textContent = `${daftar.length} produk`;

  // Ambil slice untuk halaman saat ini
  const ipp = hitungItemPerHalaman();
  const start = (halamanSekarang - 1) * ipp;
  const end = start + ipp;
  const slice = daftar.slice(start, end);

  grid.innerHTML = slice.map((p, i) => buatKartu(p, i)).join('');

  // Render pagination
  renderPagination(daftar.length, halamanSekarang);

  // Pasang event listener
  grid.querySelectorAll('.product-card').forEach(kartu => {
    const id = parseInt(kartu.dataset.id);
    kartu.addEventListener('click', (e) => {
      if (e.target.closest('.wa-btn')) {
        const produk = daftarProduk.find(p => p.id === id);
        if (produk) bukaWhatsApp(produk, 1, '', '');
        return;
      }
      if (e.target.closest('.cart-btn')) {
        tambahKeKeranjang(id);
        return;
      }
      if (e.target.closest('.btn-edit')) { bukaModalEditAdmin(id); return; }
      if (e.target.closest('.btn-hapus')) { bukaModalHapus(id); return; }
      bukaDetail(id);
    });
    kartu.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); bukaDetail(id); }
    });
  });
}

// ── Buat HTML kartu produk ───────────────────────────────────
function buatKartu(produk, index) {
  const harga = formatRupiah(produk.price);
  const img = produk.image_url
    ? (produk.image_url.startsWith('http') ? produk.image_url : produk.image_url)
    : 'https://placehold.co/400x300/fef3c7/d97706?text=Produk';

  const adminButtons = isAdmin ? `
    <div class="flex gap-1.5 mt-2">
      <button class="btn-edit flex-1 inline-flex items-center justify-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold rounded-lg py-1.5 transition"
        data-id="${produk.id}" aria-label="Edit ${produk.name}">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        Edit
      </button>
      <button class="btn-hapus flex-1 inline-flex items-center justify-center gap-1 bg-red-50 hover:bg-red-100 text-red-500 text-xs font-semibold rounded-lg py-1.5 transition"
        data-id="${produk.id}" aria-label="Hapus ${produk.name}">
        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        Hapus
      </button>
    </div>
  ` : '';

  return `
    <article
      class="product-card bg-white rounded-2xl shadow-card overflow-hidden flex flex-col cursor-pointer border border-gray-100"
      style="animation-delay: ${index * 55}ms"
      data-id="${produk.id}"
      id="card-${produk.id}"
      role="button"
      tabindex="0"
      aria-label="Lihat detail ${produk.name}">
      <!-- Gambar -->
      <div class="img-wrap relative overflow-hidden h-44 sm:h-48 shrink-0">
        <img class="card-img w-full h-full object-cover" src="${img}" alt="${produk.name}" loading="lazy"
          onerror="this.src='https://placehold.co/400x300/fef3c7/d97706?text=Produk'" />
        <span class="absolute top-2.5 left-2.5 bg-white/90 backdrop-blur text-primary-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider shadow-sm">
          ${produk.category}
        </span>
      </div>
      <!-- Body -->
      <div class="flex flex-col flex-1 p-4 gap-2">
        <h3 class="font-heading font-bold text-gray-900 text-sm sm:text-base leading-snug line-clamp-2">${produk.name}</h3>
        <p class="text-primary-600 font-bold text-base sm:text-lg">${harga}</p>
        ${produk.description && produk.description.trim()
          ? `<p class="text-gray-400 text-xs leading-relaxed line-clamp-2 flex-1">${produk.description}</p>`
          : '<span class="flex-1"></span>'
        }
        <!-- Tombol aksi -->
        <div class="flex gap-2 mt-2">
          <!-- Tambah ke Keranjang -->
          <button class="cart-btn flex-shrink-0 w-10 h-10 inline-flex items-center justify-center bg-primary-100 hover:bg-primary-200 text-primary-700 rounded-xl transition-all duration-200"
            data-id="${produk.id}" aria-label="Tambah ${produk.name} ke keranjang">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </button>
          <!-- Pesan WA -->
          <button class="wa-btn flex-1 inline-flex items-center justify-center gap-1.5 bg-wa hover:bg-wa-dark text-white font-bold text-xs rounded-xl py-2.5 transition-all duration-200 wa-btn-pulse shadow shadow-wa/25"
            data-id="${produk.id}" aria-label="Pesan ${produk.name} via WhatsApp" id="wa-btn-${produk.id}">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Pesan WA
          </button>
        </div>
        ${adminButtons}
      </div>
    </article>
  `;
}

/* ════════════════════════════════════════════════════════════
   FILTER & SORT (client-side dari data yang sudah diambil)
════════════════════════════════════════════════════════════ */

function terapkanFilter() {
  const kategori = document.getElementById('filter-kategori').value;
  const sort = document.getElementById('filter-sort').value;
  const search = document.getElementById('filter-search').value.trim().toLowerCase();

  let hasil = [...daftarProduk];
  if (kategori) hasil = hasil.filter(p => p.category === kategori);
  if (search) hasil = hasil.filter(p =>
    p.name.toLowerCase().includes(search) ||
    p.description.toLowerCase().includes(search) ||
    p.seller.toLowerCase().includes(search)
  );

  switch (sort) {
    case 'harga-asc': hasil.sort((a, b) => a.price - b.price); break;
    case 'harga-desc': hasil.sort((a, b) => b.price - a.price); break;
    case 'nama': hasil.sort((a, b) => a.name.localeCompare(b.name, 'id')); break;
  }

  produkTerfilter = hasil;
  halamanSekarang = 1; // Reset ke halaman pertama saat filter berubah
  renderProduk(hasil);
}

/* ════════════════════════════════════════════════════════════
   DETAIL PANEL
════════════════════════════════════════════════════════════ */

function bukaDetail(id) {
  const produk = daftarProduk.find(p => p.id == id);
  if (!produk) return;
  produkAktif = produk;

  const img = produk.image_url
    ? (produk.image_url.startsWith('http') ? produk.image_url : produk.image_url)
    : 'https://placehold.co/400x300/fef3c7/d97706?text=Produk';
  document.getElementById('detail-img').src = img;
  document.getElementById('detail-img').alt = produk.name;
  document.getElementById('detail-title').textContent = produk.name;
  document.getElementById('detail-harga').textContent = formatRupiah(produk.price);

  // ── Fix 2: Sembunyikan elemen deskripsi jika kosong ─────────
  const descWrap = document.getElementById('detail-deskripsi').closest('div');
  if (produk.description && produk.description.trim()) {
    document.getElementById('detail-deskripsi').textContent = produk.description;
    descWrap.classList.remove('hidden');
  } else {
    descWrap.classList.add('hidden');
  }
  document.getElementById('detail-penjual').textContent = produk.seller;
  document.getElementById('detail-lokasi-text').textContent = produk.location;
  document.getElementById('detail-kategori-badge').textContent = produk.category;
  document.getElementById('wa-qty').value = '1';
  document.getElementById('wa-name').value = '';
  document.getElementById('wa-note').value = '';

  // Google Maps per produk
  const mapsBtn = document.getElementById('detail-maps-btn');
  if (produk.maps_url && produk.maps_url.trim() !== '') {
    mapsBtn.href = produk.maps_url;
    mapsBtn.classList.remove('hidden');
  } else {
    mapsBtn.classList.add('hidden');
  }

  bukaModal('modal-detail');
}

function bukaWhatsApp(produk, qty, nama, catatan) {
  let pesan = `Halo, saya ingin memesan:\n\n`;
  pesan += `🛒 *${produk.name}*\n`;
  pesan += `💰 Harga: ${formatRupiah(produk.price)}/pcs\n`;
  pesan += `📦 Jumlah: ${qty} pcs\n`;
  if (nama) pesan += `👤 Nama: ${nama}\n`;
  if (catatan) pesan += `📝 Catatan: ${catatan}\n`;
  pesan += `\nMohon konfirmasi ketersediaan dan total harganya. Terima kasih! 🙏`;

  const wa = normalisasiWA(produk.whatsapp_link || produk.whatsapp || '');
  window.open(`https://wa.me/${wa}?text=${encodeURIComponent(pesan)}`, '_blank', 'noopener,noreferrer');
}

/* ════════════════════════════════════════════════════════════
   ADMIN: UPLOAD GAMBAR
════════════════════════════════════════════════════════════ */

function setupUploadGambar() {
  const input = document.getElementById('fp-gambar');
  if (!input) return;

  input.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;

    // Validasi ukuran client-side
    if (file.size > 5 * 1024 * 1024) {
      tampilkanToast('Ukuran file terlalu besar (maks 5MB)', 'error');
      input.value = '';
      return;
    }

    // Preview
    const reader = new FileReader();
    reader.onload = (ev) => {
      const wrap = document.getElementById('img-preview-wrap');
      const imgEl = document.getElementById('img-preview');
      const label = document.getElementById('upload-label');
      imgEl.src = ev.target.result;
      wrap.classList.remove('hidden');
      label.classList.add('hidden');
    };
    reader.readAsDataURL(file);
  });
}

function hapusGambar() {
  const input    = document.getElementById('fp-gambar');
  const wrap     = document.getElementById('img-preview-wrap');
  const label    = document.getElementById('upload-label');
  const imgField = document.getElementById('fp-image');
  const delFlag  = document.getElementById('fp-image-deleted');

  input.value    = '';   // kosongkan file input
  imgField.value = '';   // kosongkan hidden URL
  if (delFlag) delFlag.value = '1';  // ── Fix 4: tandai gambar dihapus

  // Reset src preview agar tidak menyisakan gambar lama di memori
  const imgEl = document.getElementById('img-preview');
  if (imgEl) imgEl.src = '';

  wrap.classList.add('hidden');
  label.classList.remove('hidden');
}

/* ════════════════════════════════════════════════════════════
   ADMIN: MODAL TAMBAH / EDIT PRODUK
════════════════════════════════════════════════════════════ */

function resetFormProduk() {
  document.getElementById('form-produk-id').value = '';
  document.getElementById('fp-name').value = '';
  document.getElementById('fp-category').value = '';
  document.getElementById('fp-price').value = '';
  document.getElementById('fp-description').value = '';
  document.getElementById('fp-seller').value = '';
  document.getElementById('fp-location').value = '';
  document.getElementById('fp-image').value = '';
  document.getElementById('fp-maps-url').value = '';
  document.getElementById('fp-wa').value = '';
  document.getElementById('form-produk-error').classList.add('hidden');

  // Reset upload gambar
  const input = document.getElementById('fp-gambar');
  if (input) input.value = '';
  document.getElementById('img-preview-wrap').classList.add('hidden');
  document.getElementById('upload-label').classList.remove('hidden');
}

function bukaModalTambahAdmin() {
  resetFormProduk();
  // ── Fix 4: Pastikan flag hapus gambar direset saat tambah produk baru
  const delFlag = document.getElementById('fp-image-deleted');
  if (delFlag) delFlag.value = '0';
  document.getElementById('form-produk-title').textContent = 'Tambah Produk Baru';
  document.getElementById('simpan-btn-text').textContent = 'Simpan Produk';
  bukaModal('modal-produk-form');
  setTimeout(() => document.getElementById('fp-name').focus(), 100);
}

function bukaModalEditAdmin(id) {
  const produk = daftarProduk.find(p => p.id == id);
  if (!produk) return;

  resetFormProduk();
  document.getElementById('form-produk-id').value = produk.id;
  document.getElementById('fp-name').value = produk.name;
  document.getElementById('fp-category').value = produk.category;
  document.getElementById('fp-price').value = produk.price;
  document.getElementById('fp-description').value = produk.description;
  document.getElementById('fp-seller').value = produk.seller;
  document.getElementById('fp-location').value = produk.location;
  document.getElementById('fp-image').value = produk.image_url || '';
  document.getElementById('fp-maps-url').value = produk.maps_url || '';
  document.getElementById('fp-wa').value = produk.whatsapp_link || '';

  // Tampilkan gambar lama jika ada
  if (produk.image_url) {
    const wrap  = document.getElementById('img-preview-wrap');
    const imgEl = document.getElementById('img-preview');
    const label = document.getElementById('upload-label');
    imgEl.src   = produk.image_url;
    wrap.classList.remove('hidden');
    label.classList.add('hidden');
  }

  // ── Fix 4: Reset flag hapus gambar saat buka edit ───────────
  const delFlag = document.getElementById('fp-image-deleted');
  if (delFlag) delFlag.value = '0';

  document.getElementById('form-produk-title').textContent = 'Edit Produk';
  document.getElementById('simpan-btn-text').textContent = 'Perbarui Produk';
  bukaModal('modal-produk-form');
}

async function submitProdukForm(e) {
  e.preventDefault();
  const id = document.getElementById('form-produk-id').value;
  const isEdit = id !== '';
  const action = isEdit ? 'edit_product' : 'add_product';
  const errorEl = document.getElementById('form-produk-error');
  const spinner = document.getElementById('simpan-spinner');
  const btnText = document.getElementById('simpan-btn-text');

  errorEl.classList.add('hidden');
  spinner.classList.remove('hidden');
  btnText.textContent = 'Menyimpan...';

  try {
    // Gunakan FormData untuk mendukung upload file
    const formData = new FormData();
    if (isEdit) formData.append('id', id);
    formData.append('name', document.getElementById('fp-name').value.trim());
    formData.append('category', document.getElementById('fp-category').value.trim());
    formData.append('price', document.getElementById('fp-price').value);
    formData.append('description', document.getElementById('fp-description').value.trim());
    formData.append('seller', document.getElementById('fp-seller').value.trim());
    formData.append('location', document.getElementById('fp-location').value.trim());
    formData.append('image_url', document.getElementById('fp-image').value.trim());
    formData.append('maps_url', document.getElementById('fp-maps-url').value.trim());
    formData.append('whatsapp_link', document.getElementById('fp-wa').value.trim());

    // ── Fix 4: Kirim flag hapus gambar ke backend ───────────────
    const delFlagEl = document.getElementById('fp-image-deleted');
    if (isEdit && delFlagEl) {
      formData.append('image_deleted', delFlagEl.value);
    }

    // File gambar (jika ada)
    const fileInput = document.getElementById('fp-gambar');
    if (fileInput && fileInput.files.length > 0) {
      formData.append('gambar', fileInput.files[0]);
    }

    const res = await fetch(`${API}?action=${action}`, {
      method: 'POST',
      body: formData, // tidak perlu Content-Type header, browser set otomatis
    });
    const json = await res.json();

    if (json.success) {
      tutupModal('modal-produk-form');
      tampilkanToast(json.data.message, 'success');
      await fetchProduk(); // Refresh daftar
    } else {
      errorEl.textContent = json.message;
      errorEl.classList.remove('hidden');
    }
  } catch (err) {
    errorEl.textContent = 'Koneksi gagal. Pastikan server PHP berjalan.';
    errorEl.classList.remove('hidden');
  } finally {
    spinner.classList.add('hidden');
    btnText.textContent = isEdit ? 'Perbarui Produk' : 'Simpan Produk';
  }
}

/* ════════════════════════════════════════════════════════════
   ADMIN: HAPUS PRODUK
════════════════════════════════════════════════════════════ */

function bukaModalHapus(id) {
  hapusProdukId = id;
  const produk = daftarProduk.find(p => p.id == id);
  document.getElementById('hapus-nama-produk').textContent = produk ? produk.name : '';
  bukaModal('modal-hapus');
}

async function konfirmasiHapus() {
  if (!hapusProdukId) return;
  const spinner = document.getElementById('hapus-spinner');
  const btnText = document.getElementById('hapus-btn-text');

  spinner.classList.remove('hidden');
  btnText.textContent = 'Menghapus...';

  try {
    const res = await fetch(`${API}?action=delete_product`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: hapusProdukId }),
    });
    const json = await res.json();

    if (json.success) {
      tutupModal('modal-hapus');
      tampilkanToast(json.data.message, 'success');
      hapusProdukId = null;
      await fetchProduk(); // Refresh
    } else {
      tampilkanToast(json.message, 'error');
    }
  } catch (err) {
    tampilkanToast('Koneksi gagal.', 'error');
  } finally {
    spinner.classList.add('hidden');
    btnText.textContent = 'Ya, Hapus';
  }
}

/* ════════════════════════════════════════════════════════════
   MODAL: INFO USER
════════════════════════════════════════════════════════════ */

function bukaModalUserInfo() {
  bukaModal('modal-user-info');
}

/* ════════════════════════════════════════════════════════
   ADMIN: MANAJEMEN KATEGORI
════════════════════════════════════════════════════════ */

async function fetchKategori() {
  try {
    const res = await fetch(`${API}?action=get_categories`);
    const json = await res.json();
    if (json.success) {
      daftarKategori = json.data.categories; // [{id, name}]
      // Sinkronisasi semua dropdown kategori
      const namaKategori = daftarKategori.map(k => k.name);
      updateKategoriDropdown(namaKategori);
    }
  } catch (e) {
    console.error('Gagal fetch kategori:', e);
  }
}

function bukaModalKategori() {
  // Reset state edit mode
  editingKategoriId = null;
  const btnLabel = document.getElementById('btn-tambah-kategori-label');
  if (btnLabel) btnLabel.textContent = 'Tambah';

  renderDaftarKategori();
  document.getElementById('input-kategori-baru').value = '';
  document.getElementById('kategori-error').classList.add('hidden');
  bukaModal('modal-kategori');
  setTimeout(() => document.getElementById('input-kategori-baru').focus(), 100);
}

function renderDaftarKategori() {
  const container = document.getElementById('daftar-kategori');
  if (!container) return;

  if (daftarKategori.length === 0) {
    container.innerHTML = `
      <div class="text-center py-8 text-gray-400">
        <svg class="w-10 h-10 mx-auto mb-2 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
        </svg>
        <p class="text-sm">Belum ada kategori</p>
        <p class="text-xs mt-1">Tambah kategori baru di atas</p>
      </div>
    `;
    return;
  }

  container.innerHTML = daftarKategori.map(kat => `
    <div class="flex items-center justify-between bg-gray-50 hover:bg-primary-50 rounded-xl px-4 py-3 transition group" data-id="${kat.id}">
      <div class="flex items-center gap-2.5 flex-1 min-w-0">
        <div class="w-2 h-2 bg-primary-400 rounded-full shrink-0"></div>
        <span id="kat-nama-${kat.id}" class="text-sm font-medium text-gray-700 truncate">${kat.name}</span>
      </div>
      <div class="flex items-center gap-1.5 shrink-0 ml-2">
        <!-- Tombol Edit -->
        <button onclick="editKategori(${kat.id}, '${kat.name.replace(/'/g, "\\'")}')"
          title="Edit kategori"
          class="w-8 h-8 bg-blue-50 hover:bg-blue-100 text-blue-500 hover:text-blue-700 rounded-lg flex items-center justify-center transition">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </button>
        <!-- Tombol Hapus (ikon tempat sampah, selalu terlihat, merah) -->
        <button onclick="bukaModalHapusKategori(${kat.id}, '${kat.name.replace(/'/g, "\\'")}')"
          title="Hapus kategori"
          class="w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center transition shadow-sm">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </button>
      </div>
    </div>
  `).join('');
}

async function tambahKategori() {
  const input    = document.getElementById('input-kategori-baru');
  const errorEl  = document.getElementById('kategori-error');
  const btnLabel = document.getElementById('btn-tambah-kategori-label');
  const btnTambah = document.getElementById('btn-tambah-kategori');
  const nama = input.value.trim();

  errorEl.classList.add('hidden');
  if (!nama) {
    errorEl.textContent = 'Nama kategori tidak boleh kosong.';
    errorEl.classList.remove('hidden');
    input.focus();
    return;
  }

  btnTambah.disabled = true;

  // ── Fix 3: Jika sedang edit, panggil edit_category ──────────
  if (editingKategoriId !== null) {
    try {
      const res = await fetch(`${API}?action=edit_category`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: editingKategoriId, name: nama }),
      });
      const json = await res.json();
      if (json.success) {
        input.value = '';
        editingKategoriId = null;
        btnLabel.textContent = 'Tambah';
        await fetchKategori();
        renderDaftarKategori();
        tampilkanToast(json.data.message, 'success');
      } else {
        errorEl.textContent = json.message;
        errorEl.classList.remove('hidden');
      }
    } catch (err) {
      errorEl.textContent = 'Koneksi gagal.';
      errorEl.classList.remove('hidden');
    } finally {
      btnTambah.disabled = false;
    }
    return;
  }

  // Mode tambah baru
  try {
    const res = await fetch(`${API}?action=add_category`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: nama }),
    });
    const json = await res.json();

    if (json.success) {
      input.value = '';
      await fetchKategori();       // Refresh daftar kategori
      renderDaftarKategori();      // Update tampilan modal
      tampilkanToast(json.data.message, 'success');
    } else {
      errorEl.textContent = json.message;
      errorEl.classList.remove('hidden');
    }
  } catch (err) {
    errorEl.textContent = 'Koneksi gagal.';
    errorEl.classList.remove('hidden');
  } finally {
    btnTambah.disabled = false;
  }
}

// ── Fix 3: Buka modal konfirmasi hapus kategori ─────────────
function bukaModalHapusKategori(id, nama) {
  hapusKategoriId   = id;
  hapusKategoriNama = nama;
  document.getElementById('hapus-nama-kategori').textContent = `"${nama}"`;
  bukaModal('modal-hapus-kategori');
}

// ── Fix 3: Konfirmasi hapus kategori (dipanggil dari modal) ──
async function konfirmasiHapusKategori() {
  if (!hapusKategoriId) return;
  const spinner = document.getElementById('hapus-kat-spinner');
  const btnText = document.getElementById('hapus-kat-btn-text');

  spinner.classList.remove('hidden');
  btnText.textContent = 'Menghapus...';

  try {
    const res = await fetch(`${API}?action=delete_category`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: hapusKategoriId }),
    });
    const json = await res.json();

    if (json.success) {
      tutupModal('modal-hapus-kategori');
      await fetchKategori();
      renderDaftarKategori();
      tampilkanToast(json.data.message, 'success');
      hapusKategoriId   = null;
      hapusKategoriNama = '';
    } else {
      tampilkanToast(json.message, 'error');
    }
  } catch (err) {
    tampilkanToast('Koneksi gagal.', 'error');
  } finally {
    spinner.classList.add('hidden');
    btnText.textContent = 'Ya, Hapus';
  }
}

// ── Fix 3: Edit kategori (isi input field untuk rename) ─────
function editKategori(id, namaLama) {
  editingKategoriId = id;
  const input    = document.getElementById('input-kategori-baru');
  const btnLabel = document.getElementById('btn-tambah-kategori-label');
  if (input)    { input.value = namaLama; input.focus(); }
  if (btnLabel) { btnLabel.textContent = 'Perbarui'; }
}

// Hapus kategori (fungsi lama – tidak lagi pakai confirm(), kini melalui modal)
async function hapusKategori(id, nama) {
  bukaModalHapusKategori(id, nama);
}

/* ════════════════════════════════════════════════════════════
   LOKASI: Google Maps
════════════════════════════════════════════════════════════ */

function bukaGoogleMaps() {
  const lat = -5.2581748;
  const lng = 105.285349;
  const url = `https://www.google.com/maps?q=${lat},${lng}&z=16`;
  window.open(url, '_blank', 'noopener,noreferrer');
}

/* ════════════════════════════════════════════════════════════
   INISIALISASI UTAMA
════════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', async () => {
  // Footer tahun
  document.getElementById('footer-year').textContent = new Date().getFullYear();

  // Setup upload gambar
  setupUploadGambar();

  // Cek auth dulu, lalu fetch produk & kategori
  await cekStatusAuth();
  await fetchProduk();
  await fetchKategori(); // Inisialisasi daftar kategori

  // Filter events
  document.getElementById('filter-kategori').addEventListener('change', terapkanFilter);
  document.getElementById('filter-sort').addEventListener('change', terapkanFilter);
  document.getElementById('filter-search').addEventListener('input', debounce(terapkanFilter, 300));

  // Enter pada input tambah kategori
  const inputKat = document.getElementById('input-kategori-baru');
  if (inputKat) {
    inputKat.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') { e.preventDefault(); tambahKategori(); }
    });
  }

  // Resize: re-render jika lebar layar berubah (untuk pagination responsif)
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      halamanSekarang = 1;
      renderProduk(produkTerfilter);
    }, 300);
  });

  // WA send button di detail modal
  document.getElementById('wa-send-btn').addEventListener('click', () => {
    if (!produkAktif) return;
    const qty = document.getElementById('wa-qty').value || '1';
    const nama = document.getElementById('wa-name').value.trim();
    const catatan = document.getElementById('wa-note').value.trim();

    if (!nama) {
      const inp = document.getElementById('wa-name');
      inp.focus();
      inp.classList.add('ring-2', 'ring-red-400', 'border-red-400');
      setTimeout(() => inp.classList.remove('ring-2', 'ring-red-400', 'border-red-400'), 2000);
      return;
    }

    bukaWhatsApp(produkAktif, qty, nama, catatan);
    tutupModal('modal-detail');
  });

  // Tombol tambah ke keranjang di modal detail
  document.getElementById('btn-tambah-keranjang-detail').addEventListener('click', () => {
    if (!produkAktif) return;
    const qty = parseInt(document.getElementById('wa-qty').value) || 1;
    tambahKeKeranjang(produkAktif.id, qty);
    tutupModal('modal-detail');
  });
});

