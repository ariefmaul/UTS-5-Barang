{{-- halaman dashboard untuk melihat barang menggunakan tailwind --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Dashboard Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-6">Daftar Barang</h1>
        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-6 text-left">ID</th>
                    <th class="py-3 px-6 text-left">Nama Barang</th>
                    <th class="py-3 px-6 text-left">Kode Barang</th>
                    <th class="py-3 px-6 text-left">Harga Barang</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barangs as $barang)
                    <tr class="border-b">
                        <td class="py-3 px-6">{{ $barang->id }}</td>
                        <td class="py-3 px-6">{{ $barang->nama_barang }}</td>
                        <td class="py-3 px-6">{{ $barang->kode_barang }}</td>
                        <td class="py-3 px-6">Rp {{ number_format($barang->harga_barang, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
