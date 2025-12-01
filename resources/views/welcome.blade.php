{{-- halaman dashboard untuk melihat barang menggunakan tailwind --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Dashboard Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <input type="text" placeholder="Cari Nama/Kode Barang" id="searchInput"
                class="border border-gray-300 rounded px-3 py-2 w-1/3" onkeyup="filterTable()">
            <h1 class="text-3xl font-bold">Daftar Barang</h1>
            <button id="btnAdd" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah
                Barang</button>
        </div>
        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <div class="mb-2">
                <select class="border border-gray-300 rounded px-3 py-2"
                    onchange="window.location='/?show=' + this.value">
                    <option value="5" {{ request('show') == 5 ? 'selected' : '' }}>5</option>
                    <option value="25" {{ request('show') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('show') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('show') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-6 text-left">No</th>
                    <th class="py-3 px-6 text-left">Nama Barang</th>
                    <th class="py-3 px-6 text-left">Kode Barang</th>
                    <th class="py-3 px-6 text-left">Harga Barang</th>
                    <th class="py-3 px-6 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangs as $key => $barang)
                    <tr class="border-b">
                        <td class="py-3 px-6">{{ $key + 1 }}</td>
                        <td class="py-3 px-6">{{ $barang->nama_barang }}</td>
                        <td class="py-3 px-6">{{ $barang->kode_barang }}</td>
                        <td class="py-3 px-6">Rp {{ number_format($barang->harga_barang, 2, ',', '.') }}</td>
                        <td class="py-3 px-6">
                            <button data-id="{{ $barang->id }}"
                                class="btn-edit bg-yellow-400 text-white px-3 py-1 rounded mr-2">Edit</button>
                            <button data-id="{{ $barang->id }}"
                                class="btn-delete bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">

            {{ $barangs->links() }}
        </div>
    </div>

    <!-- Modal (create / edit) -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg w-96 p-6">
            <h2 id="modalTitle" class="text-xl font-semibold mb-4">Tambah Barang</h2>
            <form id="formBarang">
                <input type="hidden" id="barangId">
                <div class="mb-3">
                    <label class="block text-sm">Nama Barang</label>
                    <input id="nama_barang" name="nama_barang" class="w-full border rounded px-2 py-1" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm">Kode Barang</label>
                    <input id="kode_barang" name="kode_barang" class="w-full border rounded px-2 py-1" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm">Harga Barang</label>
                    <input id="harga_barang" name="harga_barang" type="number" class="w-full border rounded px-2 py-1"
                        required>
                </div>
                <div class="flex justify-end">
                    <button type="button" id="btnCancel" class="mr-2 px-4 py-2">Batal</button>
                    <button type="submit" id="btnSave"
                        class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts: Axios + SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function filterTable() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();
                const kode = row.cells[2].textContent.toLowerCase();
                if (nama.includes(input) || kode.includes(input)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        // Setup CSRF for Axios
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute(
            'content');

        const modal = document.getElementById('modal');
        const modalTitle = document.getElementById('modalTitle');
        const form = document.getElementById('formBarang');
        const barangId = document.getElementById('barangId');

        document.getElementById('btnAdd').addEventListener('click', () => {
            openCreate();
        });

        document.getElementById('btnCancel').addEventListener('click', () => {
            closeModal();
        });

        function openCreate() {
            modalTitle.textContent = 'Tambah Barang';
            barangId.value = '';
            form.nama_barang.value = '';
            form.kode_barang.value = '';
            form.harga_barang.value = '';
            modal.classList.remove('hidden');
        }

        function openEdit(id) {
            axios.get(`/barang/${id}`).then(res => {
                const data = res.data;
                modalTitle.textContent = 'Edit Barang';
                barangId.value = data.id;
                form.nama_barang.value = data.nama_barang;
                form.kode_barang.value = data.kode_barang;
                form.harga_barang.value = data.harga_barang;
                modal.classList.remove('hidden');
            }).catch(err => {
                Swal.fire('Error', 'Gagal mengambil data', 'error');
            });
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const id = barangId.value;
            const payload = {
                nama_barang: form.nama_barang.value,
                kode_barang: form.kode_barang.value,
                harga_barang: form.harga_barang.value,
            };

            if (id) {
                axios.put(`/barang/${id}`, payload)
                    .then(res => {
                        Swal.fire('Sukses', res.data.message, 'success').then(() => location.reload());
                    }).catch(err => handleError(err));
            } else {
                axios.post('/barang', payload)
                    .then(res => {
                        Swal.fire('Sukses', res.data.message, 'success').then(() => location.reload());
                    }).catch(err => handleError(err));
            }
        });

        function handleError(err) {
            if (err.response && err.response.data && err.response.data.errors) {
                const errs = err.response.data.errors;
                let msg = Object.values(errs).map(a => a.join(' ')).join('\n');
                Swal.fire('Gagal', msg, 'error');
            } else if (err.response && err.response.data && err.response.data.message) {
                Swal.fire('Gagal', err.response.data.message, 'error');
            } else {
                Swal.fire('Gagal', 'Terjadi kesalahan', 'error');
            }
        }

        // attach edit/delete handlers
        document.querySelectorAll('.btn-edit').forEach(b => {
            b.addEventListener('click', () => openEdit(b.getAttribute('data-id')));
        });

        document.querySelectorAll('.btn-delete').forEach(b => {
            b.addEventListener('click', () => {
                const id = b.getAttribute('data-id');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                }).then(result => {
                    if (result.isConfirmed) {
                        axios.delete(`/barang/${id}`).then(res => {
                            Swal.fire('Terhapus', res.data.message, 'success').then(() =>
                                location.reload());
                        }).catch(err => handleError(err));
                    }
                });
            });
        });
    </script>
</body>

</html>
