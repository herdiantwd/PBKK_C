'use strict';

// Seluruh data berikut adalah contoh presentasi, bukan inventori tiket nyata.
const events = [
  { id: 'sound-city', title: 'Sound of the City 2027', category: 'Konser', city: 'Surabaya', venue: 'Grand City Convention Hall', date: '2027-01-23', time: '16.00–22.00 WIB', price: 150000, quota: 120, popularity: 6, published: '2026-12-01', style: 'sound', poster: 'SOUND OF<br>THE <i>CITY.</i>', kicker: 'A NIGHT TO REMEMBER', description: 'Satu panggung, beragam warna musik. Bayangkan akhir pekan dengan penampilan musik dan suasana kota yang penuh energi.' },
  { id: 'design-forward', title: 'Design Forward: UI/UX Workshop', category: 'Seminar & Workshop', city: 'Jakarta', venue: 'Creative Hub Jakarta', date: '2027-01-30', time: '09.00–16.00 WIB', price: 99000, quota: 40, popularity: 5, published: '2026-12-05', style: 'design', poster: 'design<br><i>forward.</i>', kicker: 'IDEAS INTO EXPERIENCES', description: 'Eksplorasi proses desain produk digital, mulai dari memahami pengguna hingga menyusun prototipe antarmuka bersama peserta lain.' },
  { id: 'ruang-rasa', title: 'Ruang Rasa: Food & Art Festival', category: 'Festival & Pameran', city: 'Bandung', venue: 'Kiara Artha Park', date: '2027-02-06', time: '10.00–21.00 WIB', price: 35000, quota: 200, popularity: 4, published: '2026-12-03', style: 'food', poster: 'ruang<br><i>rasa.</i>', kicker: 'GOOD FOOD. GOOD MOOD.', description: 'Pertemuan cita rasa, karya seni, dan kreativitas lokal. Sebuah konsep festival untuk menikmati akhir pekan bersama orang terdekat.' },
  { id: 'digital-class', title: 'Digital Class: Mulai Karier di Tech', category: 'Pendidikan', city: 'Online', venue: 'Kelas daring interaktif', date: '2027-02-13', time: '10.00–12.00 WIB', price: 0, quota: 80, popularity: 3, published: '2026-12-08', style: 'tech', poster: 'BUILD YOUR<br><i>NEXT.</i>', kicker: 'LEARN TODAY. CREATE TOMORROW.', description: 'Kenali berbagai jalur karier teknologi dan susun langkah belajar pertamamu melalui sesi pengenalan yang ramah pemula.' },
  { id: 'weekend-connect', title: 'Weekend Connect: Creative Meetup', category: 'Komunitas', city: 'Yogyakarta', venue: 'Ruang Kolaborasi Jogja', date: '2027-02-20', time: '15.00–18.00 WIB', price: 25000, quota: 30, popularity: 2, published: '2026-12-07', style: 'community', poster: 'HELLO,<br><i>NEW FRIENDS.</i>', kicker: 'MEET. SHARE. CONNECT.', description: 'Ruang bertemu untuk berbagi ide, bertukar cerita, dan membangun koneksi dengan komunitas kreatif dalam suasana santai.' },
  { id: 'jazz-senja', title: 'Jazz di Kala Senja', category: 'Konser', city: 'Surabaya', venue: 'Taman Budaya Jawa Timur', date: '2027-02-27', time: '16.30–21.00 WIB', price: 125000, quota: 0, popularity: 1, published: '2026-12-06', style: 'jazz', poster: 'jazz<br>di kala <i>senja.</i>', kicker: 'SLOW DOWN. TUNE IN.', description: 'Konsep konser intim dengan alunan jazz dan suasana senja. Acara contoh ini digunakan untuk memperlihatkan kondisi tiket habis.' },
];

const money = value => value === 0 ? 'Gratis' : new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
const dateLabel = value => new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(`${value}T12:00:00`));
const state = { category: '', sort: 'popular', query: '', city: '' };
const grid = document.querySelector('#event-grid');
const dialog = document.querySelector('#event-dialog');
let dialogTrigger;

function renderEvents() {
  const filtered = events.filter(event => (!state.category || event.category === state.category) && (!state.city || event.city === state.city) && `${event.title} ${event.category} ${event.city} ${event.venue}`.toLocaleLowerCase('id-ID').includes(state.query));
  filtered.sort((a, b) => state.sort === 'popular' ? b.popularity - a.popularity : b.published.localeCompare(a.published));
  grid.innerHTML = filtered.map(event => `<article class="event-card">
    <div class="event-poster ${event.style}" aria-hidden="true"><span class="poster-kicker">${event.kicker}</span><div class="poster-shape"></div><strong>${event.poster}</strong><span class="poster-brand">TIKETIN COLLECTION / 2027</span><span class="poster-badge">${event.quota === 0 ? 'Tiket habis' : event.price === 0 ? 'Acara gratis' : 'Pilihan seru'}</span></div>
    <div class="event-content"><span class="event-category">${event.category}</span><h3><button type="button" class="event-title" data-event="${event.id}" aria-haspopup="dialog">${event.title}</button></h3><p class="event-meta"><span aria-hidden="true">▦</span> ${dateLabel(event.date)}</p><p class="event-meta"><span aria-hidden="true">◎</span> ${event.city} · ${event.venue}</p><div class="card-bottom"><div><span>Mulai dari</span><strong>${money(event.price)}</strong></div><button class="detail-button" type="button" data-event="${event.id}" aria-label="Lihat detail ${event.title}" aria-haspopup="dialog">Lihat detail</button></div></div>
  </article>`).join('');
  document.querySelector('#result-count').textContent = `${filtered.length} acara contoh`;
  document.querySelector('#empty-state').hidden = filtered.length > 0;
}

document.querySelector('#search-form').addEventListener('submit', event => {
  event.preventDefault();
  state.query = document.querySelector('#query').value.trim().toLocaleLowerCase('id-ID');
  state.city = document.querySelector('#city').value;
  renderEvents();
  document.querySelector('#jelajah').scrollIntoView({ behavior: 'smooth' });
});

document.querySelectorAll('[data-category]').forEach(button => button.addEventListener('click', () => {
  state.category = button.dataset.category;
  document.querySelectorAll('[data-category]').forEach(item => {
    item.classList.toggle('active', item === button);
    item.setAttribute('aria-pressed', String(item === button));
  });
  renderEvents();
}));

document.querySelectorAll('[data-sort]').forEach(button => button.addEventListener('click', () => {
  state.sort = button.dataset.sort;
  document.querySelectorAll('[data-sort]').forEach(item => {
    item.classList.toggle('active', item === button);
    item.setAttribute('aria-pressed', String(item === button));
  });
  renderEvents();
}));

document.querySelector('#reset-search').addEventListener('click', () => {
  document.querySelector('#search-form').reset();
  state.query = '';
  state.city = '';
  document.querySelector('[data-category=""]').click();
});

grid.addEventListener('click', click => {
  const trigger = click.target.closest('[data-event]');
  if (!trigger) return;
  const event = events.find(item => item.id === trigger.dataset.event);
  dialogTrigger = trigger;
  const tiers = event.price === 0 ? [{ name: 'Regular', price: 0 }] : [{ name: 'Regular', price: event.price }, { name: 'VIP', price: event.price + 100000 }];
  document.querySelector('#event-detail').innerHTML = `<span class="event-category">${event.category}</span><h2 id="detail-title">${event.title}</h2><p class="detail-description">${event.description}</p><div class="detail-facts"><p><strong>Jadwal</strong>${dateLabel(event.date)}<br>${event.time}</p><p><strong>Lokasi</strong>${event.venue}<br>${event.city}</p></div><p class="stock-label">${event.quota > 0 ? `Sisa kuota contoh: ${event.quota} tiket` : 'Tiket contoh habis'}</p>
    <form id="estimate-form"><div class="estimate-fields"><label for="ticket-type">Kategori tiket<select id="ticket-type" ${event.quota === 0 ? 'disabled' : ''}>${tiers.map(tier => `<option value="${tier.price}">${tier.name} · ${money(tier.price)}</option>`).join('')}</select></label><label for="quantity">Jumlah tiket<input id="quantity" type="number" min="1" max="5" value="1" required ${event.quota === 0 ? 'disabled' : ''}></label></div><small>Maksimal 5 tiket per simulasi. Tanpa biaya admin dalam contoh ini.</small><div class="estimate-total"><span>Estimasi total</span><output id="estimate-total" aria-live="polite"></output></div><p class="demo-disclaimer">Pratinjau saja. Tidak ada reservasi, pembayaran, atau penerbitan e-ticket. Kuota merupakan data contoh.</p></form>`;
  const quantity = document.querySelector('#quantity');
  const updateTotal = () => {
    const valid = quantity.checkValidity();
    document.querySelector('#estimate-total').textContent = event.quota === 0 ? 'Tiket habis' : valid ? money(Number(document.querySelector('#ticket-type').value) * quantity.valueAsNumber) : 'Pilih 1–5 tiket';
  };
  document.querySelector('#estimate-form').addEventListener('submit', submit => submit.preventDefault());
  document.querySelector('#estimate-form').addEventListener('input', updateTotal);
  document.querySelector('#estimate-form').addEventListener('change', updateTotal);
  updateTotal();
  dialog.showModal();
});

document.querySelector('#close-dialog').addEventListener('click', () => dialog.close());
dialog.addEventListener('click', event => { if (event.target === dialog && (event.clientX < dialog.getBoundingClientRect().left || event.clientX > dialog.getBoundingClientRect().right || event.clientY < dialog.getBoundingClientRect().top || event.clientY > dialog.getBoundingClientRect().bottom)) dialog.close(); });
dialog.addEventListener('close', () => dialogTrigger?.focus());
const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');
menuToggle.addEventListener('click', () => {
  const open = menuToggle.getAttribute('aria-expanded') !== 'true';
  menuToggle.setAttribute('aria-expanded', String(open));
  navigation.classList.toggle('is-open', open);
});
navigation.querySelectorAll('a').forEach(link => link.addEventListener('click', () => { menuToggle.setAttribute('aria-expanded', 'false'); navigation.classList.remove('is-open'); }));
document.addEventListener('keydown', event => { if (event.key === 'Escape' && navigation.classList.contains('is-open')) { menuToggle.setAttribute('aria-expanded', 'false'); navigation.classList.remove('is-open'); menuToggle.focus(); } });
renderEvents();
