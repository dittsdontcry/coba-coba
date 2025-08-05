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
    <form action="{{route('toko.update', $toko)}}" method="post">
        @csrf
        @method('PUT')
        <input type="text" name="buah" value="{{$toko->buah}}">
        <input type="number" name="harga" value="{{$toko->harga}}">
        <input type="number" name="stok" value="{{$toko->stok}}">
        <button type="submit">edit</button>
    </form>
</body>
</html>