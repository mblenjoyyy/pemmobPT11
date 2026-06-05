<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body style="padding: 20px; font-family: Arial;">
    <h2>Tambah Produk Baru</h2>
    <form action="{{ route('product.store') }}" method="POST">
        @csrf
        <label>Nama Produk:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="price" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stock" required><br><br>

        <button type="submit">Simpan Produk</button>
        <a href="{{ route('product.index') }}">Batal</a>
    </form>
</body>
</html>