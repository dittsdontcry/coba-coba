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
    <form action="{{route('toko.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        
    <input type="text" name="buah" id="" placeholder="buah">
    <input type="number" name="harga" id="" placeholder="harga">
    <input type="number" name="stok" id="" placeholder="stok">
    <button type="submit">tambah</button>
    </form>
</body>
</html>