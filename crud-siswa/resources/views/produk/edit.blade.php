<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>edit</h1>
    <form action="{{route('produk.update', $produk)}}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="produk" value="{{$produk->produk}}">
        <input type="number" name="stok" value="{{$produk->stok}}">
        <input type="number" name="harga" value="{{$produk->harga}}">
        <button type="submit">edit</button>
       </form>
</body>
</html>