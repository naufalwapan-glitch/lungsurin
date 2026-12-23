import 'bootstrap/dist/css/bootstrap.min.css';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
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
