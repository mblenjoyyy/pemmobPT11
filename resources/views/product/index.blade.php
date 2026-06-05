<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>
<body style="padding: 20px; font-family: Arial;">
    <h2>Data Produk</h2>
    <a href="{{ route('product.create') }}" style="background: blue; color: white; padding: 10px; text-decoration: none;">+ Tambah Produk Baru</a>
    <br><br>
    
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <a href="{{ route('product.edit', $p->id) }}">Edit</a> | 
                <form action="{{ route('product.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>