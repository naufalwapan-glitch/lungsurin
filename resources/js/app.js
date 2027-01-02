import 'bootstrap/dist/css/bootstrap.min.css';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import '../css/lungsurin.css';
import 'bootstrap';
import DataTable from 'datatables.net-bs5';
import Swal from 'sweetalert2';
import Chart from 'chart.js/auto';

document.querySelectorAll('.datatable').forEach(t => new DataTable(t));
document.addEventListener('submit', async e => {
    const f = e.target;
    if (!f.dataset.confirm) return;
    e.preventDefault();
    const r = await Swal.fire({ title: f.dataset.confirm, icon: 'question', showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal' });
    if (r.isConfirmed) f.submit();
});
const c = document.getElementById('chart');
if (c) new Chart(c, { type: 'bar', data: { labels: JSON.parse(c.dataset.labels), datasets: [{ label: 'Jumlah barang', data: JSON.parse(c.dataset.values) }] } });

// Foto: bisa ditarik dari folder atau dipilih, lalu langsung tampil pratinjaunya.
const zone = document.querySelector('.dropzone');
if (zone) {
    const input = zone.querySelector('input'), img = zone.querySelector('img');
    const info = document.querySelector('.dropzone-info'), hint = info.textContent;
    const original = img.getAttribute('src');
    ['dragenter', 'dragover'].forEach(n => zone.addEventListener(n, () => zone.classList.add('dragging')));
    ['dragleave', 'drop'].forEach(n => zone.addEventListener(n, () => zone.classList.remove('dragging')));
    // Cegah browser membuka file kalau dilepas di luar kotak.
    ['dragover', 'drop'].forEach(n => window.addEventListener(n, e => { if (e.target !== input) e.preventDefault(); }));
    input.addEventListener('change', () => {
        let file = input.files[0];
        let error = '';
        if (file && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) error = 'File harus JPG, PNG, atau WebP.';
        else if (file && file.size > 2 * 1024 * 1024) error = 'Foto lebih dari 2 MB. Pilih yang lebih kecil.';
        if (error) { input.value = ''; file = null; }
        const src = file ? URL.createObjectURL(file) : original;
        src ? img.setAttribute('src', src) : img.removeAttribute('src');
        zone.classList.toggle('has-image', !!src);
        info.textContent = error || (file ? file.name : hint);
        info.classList.toggle('text-danger', !!error);
    });
}
