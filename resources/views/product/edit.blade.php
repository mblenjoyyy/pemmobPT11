<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body style="padding: 20px; font-family: Arial;">
    <h2>Edit Produk</h2>
    <form action="{{ route('product.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Produk:</label><br>
        <input type="text" name="name" value="{{ $product->name }}" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="price" value="{{ $product->price }}" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stock" value="{{ $product->stock }}" required><br><br>

        <button type="submit">Update Produk</button>
        <a href="{{ route('product.index') }}">Batal</a>
    </form>
</body>
</html>