/**
 * ================================================
 *  UMKM Desa Rejomulyo – script.js
 *  Frontend logic: Auth, CRUD, Filter, UI
 * ================================================
 */

// ── State Global ────────────────────────────────────────────
let isAdmin        = false;
let adminWa        = '6281234567890';
let daftarProduk   = [];
let produkTerfilter = [];
let produkAktif    = null;  // produk yang dibuka di detail
let hapusProdukId  = null;  // id produk yang akan dihapus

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
    const eased   = 1 - Math.pow(1 - progres, 3);
    el.textContent = Math.round(eased * target);
    if (progres < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}

function debounce(fn, delay) {
  let timer;
  return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
}

// Toast notification
function tampilkanToast(pesan, tipe = 'success') {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');

  const warna = {
    success: 'bg-green-500',
    error:   'bg-red-500',
    info:    'bg-blue-500',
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
    const res  = await fetch(`${API}?action=check_auth`);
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
  const badge        = document.getElementById('admin-badge');
  const btnAuth      = document.getElementById('btn-auth');
  const authLabel    = document.getElementById('auth-label');
  const adminToolbar = document.getElementById('admin-toolbar');
  const userAddBtn   = document.getElementById('user-add-btn-wrap');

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
    waLink.href = `https://wa.me/${adminWa}?text=${pesan}`;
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
  const errorEl  = document.getElementById('login-error');
  const spinner  = document.getElementById('login-spinner');
  const btnText  = document.getElementById('login-btn-text');

  errorEl.classList.add('hidden');
  spinner.classList.remove('hidden');
  btnText.textContent = 'Memproses...';

  try {
    const res  = await fetch(`${API}?action=login`, {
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
      renderProduk(produkTerfilter); // Re-render dengan admin buttons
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
  } catch (e) {}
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
   PRODUK: FETCH & RENDER
════════════════════════════════════════════════════════════ */

async function fetchProduk(params = {}) {
  tampilkanSkeleton();

  const queryStr = new URLSearchParams({
    action:   'get_products',
    category: params.category || '',
    search:   params.search   || '',
    sort:     params.sort     || 'default',
  }).toString();

  try {
    const res  = await fetch(`${API}?${queryStr}`);
    const json = await res.json();

    if (!json.success) throw new Error(json.message);

    daftarProduk    = json.data.products;
    produkTerfilter = [...daftarProduk];

    // Update kategori dropdown
    updateKategoriDropdown(json.data.categories);

    // Update stats hero
    const kategoriUnik = json.data.categories.length;
    const totalEl = document.getElementById('stat-total');
    const katEl   = document.getElementById('stat-kategori');
    animasiCounter(totalEl, json.data.total);
    animasiCounter(katEl,   kategoriUnik);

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
  const grid     = document.getElementById('product-grid');
  skeleton.classList.remove('hidden');
  grid.classList.add('hidden');
  document.getElementById('empty-state').classList.add('hidden');
  document.getElementById('empty-state').classList.remove('flex');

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
  const select = document.getElementById('filter-kategori');
  const current = select.value;
  select.innerHTML = '<option value="">Semua Kategori</option>';
  kategoriList.forEach(kat => {
    const opt = document.createElement('option');
    opt.value = kat; opt.textContent = kat;
    if (kat === current) opt.selected = true;
    select.appendChild(opt);
  });

  // Update datalist untuk form produk
  const datalist = document.getElementById('kategori-list');
  if (datalist) {
    datalist.innerHTML = '';
    kategoriList.forEach(kat => {
      const opt = document.createElement('option');
      opt.value = kat;
      datalist.appendChild(opt);
    });
  }
}

// ── Render kartu produk ──────────────────────────────────────
function renderProduk(daftar) {
  const grid      = document.getElementById('product-grid');
  const emptyEl   = document.getElementById('empty-state');
  const countEl   = document.getElementById('result-count');

  grid.innerHTML = '';

  if (daftar.length === 0) {
    emptyEl.classList.remove('hidden');
    emptyEl.classList.add('flex');
    countEl.textContent = '0 produk';
    return;
  }

  emptyEl.classList.add('hidden');
  emptyEl.classList.remove('flex');
  countEl.textContent = `${daftar.length} produk`;
  grid.innerHTML = daftar.map((p, i) => buatKartu(p, i)).join('');

  // Pasang event listener
  grid.querySelectorAll('.product-card').forEach(kartu => {
    const id = parseInt(kartu.dataset.id);
    kartu.addEventListener('click', (e) => {
      if (e.target.closest('.wa-btn')) {
        const produk = daftarProduk.find(p => p.id === id);
        if (produk) bukaWhatsApp(produk, 1, '', '');
        return;
      }
      if (e.target.closest('.btn-edit'))   { bukaModalEditAdmin(id); return; }
      if (e.target.closest('.btn-hapus'))  { bukaModalHapus(id); return; }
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
  const img   = produk.image_url || 'https://placehold.co/400x300/fef3c7/d97706?text=Produk';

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
        <p class="text-gray-400 text-xs leading-relaxed line-clamp-2 flex-1">${produk.description}</p>
        <button class="wa-btn mt-2 w-full inline-flex items-center justify-center gap-2 bg-wa hover:bg-wa-dark text-white font-bold text-sm rounded-xl py-2.5 transition-all duration-200 wa-btn-pulse shadow shadow-wa/25"
          data-id="${produk.id}" aria-label="Pesan ${produk.name} via WhatsApp" id="wa-btn-${produk.id}">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Pesan via WhatsApp
        </button>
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
  const sort     = document.getElementById('filter-sort').value;
  const search   = document.getElementById('filter-search').value.trim().toLowerCase();

  let hasil = [...daftarProduk];
  if (kategori) hasil = hasil.filter(p => p.category === kategori);
  if (search)   hasil = hasil.filter(p =>
    p.name.toLowerCase().includes(search) ||
    p.description.toLowerCase().includes(search) ||
    p.seller.toLowerCase().includes(search)
  );

  switch (sort) {
    case 'harga-asc':  hasil.sort((a, b) => a.price - b.price); break;
    case 'harga-desc': hasil.sort((a, b) => b.price - a.price); break;
    case 'nama':       hasil.sort((a, b) => a.name.localeCompare(b.name, 'id')); break;
  }

  produkTerfilter = hasil;
  renderProduk(hasil);
}

/* ════════════════════════════════════════════════════════════
   DETAIL PANEL
════════════════════════════════════════════════════════════ */

function bukaDetail(id) {
  const produk = daftarProduk.find(p => p.id == id);
  if (!produk) return;
  produkAktif = produk;

  const img = produk.image_url || 'https://placehold.co/400x300/fef3c7/d97706?text=Produk';
  document.getElementById('detail-img').src            = img;
  document.getElementById('detail-img').alt            = produk.name;
  document.getElementById('detail-title').textContent  = produk.name;
  document.getElementById('detail-harga').textContent  = formatRupiah(produk.price);
  document.getElementById('detail-deskripsi').textContent = produk.description;
  document.getElementById('detail-penjual').textContent   = produk.seller;
  document.getElementById('detail-lokasi-text').textContent = produk.location;
  document.getElementById('detail-kategori-badge').textContent = produk.category;
  document.getElementById('wa-qty').value  = '1';
  document.getElementById('wa-name').value = '';
  document.getElementById('wa-note').value = '';

  bukaModal('modal-detail');
}

function bukaWhatsApp(produk, qty, nama, catatan) {
  let pesan  = `Halo, saya ingin memesan:\n\n`;
  pesan += `🛒 *${produk.name}*\n`;
  pesan += `💰 Harga: ${formatRupiah(produk.price)}/pcs\n`;
  pesan += `📦 Jumlah: ${qty} pcs\n`;
  if (nama)    pesan += `👤 Nama: ${nama}\n`;
  if (catatan) pesan += `📝 Catatan: ${catatan}\n`;
  pesan += `\nMohon konfirmasi ketersediaan dan total harganya. Terima kasih! 🙏`;

  const wa = produk.whatsapp_link || produk.whatsapp;
  window.open(`https://wa.me/${wa}?text=${encodeURIComponent(pesan)}`, '_blank', 'noopener,noreferrer');
}

/* ════════════════════════════════════════════════════════════
   ADMIN: MODAL TAMBAH / EDIT PRODUK
════════════════════════════════════════════════════════════ */

function resetFormProduk() {
  document.getElementById('form-produk-id').value    = '';
  document.getElementById('fp-name').value           = '';
  document.getElementById('fp-category').value       = '';
  document.getElementById('fp-price').value          = '';
  document.getElementById('fp-description').value    = '';
  document.getElementById('fp-seller').value         = '';
  document.getElementById('fp-location').value       = '';
  document.getElementById('fp-image').value          = '';
  document.getElementById('fp-wa').value             = '';
  document.getElementById('form-produk-error').classList.add('hidden');
}

function bukaModalTambahAdmin() {
  resetFormProduk();
  document.getElementById('form-produk-title').textContent = 'Tambah Produk Baru';
  document.getElementById('simpan-btn-text').textContent   = 'Simpan Produk';
  bukaModal('modal-produk-form');
  setTimeout(() => document.getElementById('fp-name').focus(), 100);
}

function bukaModalEditAdmin(id) {
  const produk = daftarProduk.find(p => p.id == id);
  if (!produk) return;

  resetFormProduk();
  document.getElementById('form-produk-id').value   = produk.id;
  document.getElementById('fp-name').value          = produk.name;
  document.getElementById('fp-category').value      = produk.category;
  document.getElementById('fp-price').value         = produk.price;
  document.getElementById('fp-description').value   = produk.description;
  document.getElementById('fp-seller').value        = produk.seller;
  document.getElementById('fp-location').value      = produk.location;
  document.getElementById('fp-image').value         = produk.image_url;
  document.getElementById('fp-wa').value            = produk.whatsapp_link;

  document.getElementById('form-produk-title').textContent = 'Edit Produk';
  document.getElementById('simpan-btn-text').textContent   = 'Perbarui Produk';
  bukaModal('modal-produk-form');
}

async function submitProdukForm(e) {
  e.preventDefault();
  const id      = document.getElementById('form-produk-id').value;
  const isEdit  = id !== '';
  const action  = isEdit ? 'edit_product' : 'add_product';
  const errorEl = document.getElementById('form-produk-error');
  const spinner = document.getElementById('simpan-spinner');
  const btnText = document.getElementById('simpan-btn-text');

  errorEl.classList.add('hidden');
  spinner.classList.remove('hidden');
  btnText.textContent = 'Menyimpan...';

  const payload = {
    ...(isEdit && { id }),
    name:          document.getElementById('fp-name').value.trim(),
    category:      document.getElementById('fp-category').value.trim(),
    price:         parseInt(document.getElementById('fp-price').value) || 0,
    description:   document.getElementById('fp-description').value.trim(),
    seller:        document.getElementById('fp-seller').value.trim(),
    location:      document.getElementById('fp-location').value.trim(),
    image_url:     document.getElementById('fp-image').value.trim(),
    whatsapp_link: document.getElementById('fp-wa').value.trim(),
  };

  try {
    const res  = await fetch(`${API}?action=${action}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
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
    const res  = await fetch(`${API}?action=delete_product`, {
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

/* ════════════════════════════════════════════════════════════
   LOKASI: Google Maps
════════════════════════════════════════════════════════════ */

function bukaGoogleMaps() {
  const lat = -5.363986;
  const lng = 105.289048;
  const url = `https://www.google.com/maps?q=${lat},${lng}&z=16`;
  window.open(url, '_blank', 'noopener,noreferrer');
}

/* ════════════════════════════════════════════════════════════
   INISIALISASI UTAMA
════════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', async () => {
  // Footer tahun
  document.getElementById('footer-year').textContent = new Date().getFullYear();

  // Cek auth dulu, lalu fetch produk
  await cekStatusAuth();
  await fetchProduk();

  // Filter events
  document.getElementById('filter-kategori').addEventListener('change', terapkanFilter);
  document.getElementById('filter-sort').addEventListener('change', terapkanFilter);
  document.getElementById('filter-search').addEventListener('input', debounce(terapkanFilter, 300));

  // WA send button di detail modal
  document.getElementById('wa-send-btn').addEventListener('click', () => {
    if (!produkAktif) return;
    const qty    = document.getElementById('wa-qty').value || '1';
    const nama   = document.getElementById('wa-name').value.trim();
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
});
