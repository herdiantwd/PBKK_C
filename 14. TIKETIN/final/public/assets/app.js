'use strict';
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => { if (!confirm(form.dataset.confirm)) event.preventDefault(); }));
  if (typeof DataTable !== 'undefined') document.querySelectorAll('.data-table').forEach(table => new DataTable(table, { pageLength: 10, order: [], language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ baris', info: '_START_–_END_ dari _TOTAL_ baris', infoEmpty: 'Belum ada data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada data', paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' } } }));
  const booking = document.querySelector('#booking-form');
  const format = value => value === 0 ? 'Rp0' : new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
  if (booking) {
    const quantity = document.querySelector('#quantity');
    const container = document.querySelector('#attendees');
    const button = document.querySelector('#book-button');
    let previous = [];
    const update = () => {
      previous = [...container.querySelectorAll('.attendee-row')].map(row => ({ name: row.querySelector('[data-field="name"]').value, email: row.querySelector('[data-field="email"]').value }));
      const selected = booking.querySelector('[name="ticket_id"]:checked');
      quantity.max = selected ? selected.dataset.max : 20;
      const valid = selected && quantity.checkValidity();
      const count = Number.isInteger(quantity.valueAsNumber) ? Math.max(0, Math.min(20, quantity.valueAsNumber)) : 0;
      container.replaceChildren();
      for (let i = 0; i < count; i++) {
        const row = document.createElement('div'); row.className = 'attendee-row mb-3';
        const legend = document.createElement('p'); legend.className = 'small fw-semibold mb-2'; legend.textContent = `Peserta ${i + 1}`; row.append(legend);
        for (const [field, label, type, max] of [['name', 'Nama', 'text', 120], ['email', 'Email', 'email', 190]]) {
          const input = document.createElement('input'); const caption = document.createElement('label');
          input.id = `attendee-${i}-${field}`; input.name = `attendees[${i}][${field}]`; input.type = type; input.required = true; input.maxLength = max; input.dataset.field = field; input.className = 'form-control mb-2';
          input.value = previous[i]?.[field] ?? (i === 0 ? container.dataset[field] : '');
          caption.htmlFor = input.id; caption.textContent = label; caption.className = 'form-label small'; row.append(caption, input);
        }
        container.append(row);
      }
      if (button) button.disabled = !valid;
      const subtotal = valid ? Number(selected.dataset.price) * count : 0;
      const fee = subtotal > 0 ? Number(document.querySelector('#fee').dataset.fee) : 0;
      document.querySelector('#subtotal').textContent = valid ? format(subtotal) : 'Pilih kategori dan jumlah valid';
      document.querySelector('#fee').textContent = format(fee);
      document.querySelector('#total').textContent = valid ? format(subtotal + fee) : '—';
    };
    booking.querySelectorAll('[name="ticket_id"]').forEach(radio => radio.addEventListener('change', update));
    quantity.addEventListener('input', update);
    update();
  }
  const chart = document.querySelector('#chart-data');
  if (chart && typeof Chart !== 'undefined') {
    const values = JSON.parse(chart.textContent);
    new Chart(document.querySelector('#sales-chart'), { type: 'bar', data: { labels: values.map(item => item.name), datasets: [{ label: 'Tiket terjual', data: values.map(item => item.sold), backgroundColor: '#2563eb', borderRadius: 6 }] }, options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } } });
  }
  const scannerButton = document.querySelector('#start-scanner');
  if (scannerButton) scannerButton.addEventListener('click', () => {
    const status = document.querySelector('#scanner-status');
    if (typeof Html5QrcodeScanner === 'undefined') { status.textContent = 'Pemindai belum tersedia. Gunakan pembaca QR eksternal dan masukkan token.'; return; }
    scannerButton.disabled = true;
    const scanner = new Html5QrcodeScanner('qr-reader', { fps: 8, qrbox: { width: 220, height: 220 }, rememberLastUsedCamera: false }, false);
    scanner.render(text => {
      if (!/^[a-f0-9]{64}$/.test(text)) { status.textContent = 'QR bukan token tiket TIKETIN.'; return; }
      document.querySelector('#token').value = text;
      status.textContent = 'QR terbaca. Pastikan acara sesuai, lalu tekan Validasi & check-in.';
      scanner.clear().then(() => { scannerButton.disabled = false; }).catch(() => { scannerButton.disabled = false; });
    }, () => {});
  });
});
