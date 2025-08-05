<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>tambah</h1>
    <form action="{{route('produk.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="produk" placeholder="produk">
        <input type="number" name="stok" placeholder="stok">
        <input type="number" name="harga" placeholder="harga">
        <button type="submit">tambah</button>
    </form>
</body>
</html>