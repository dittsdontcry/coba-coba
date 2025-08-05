<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>produk</h1>
    <a href="{{route('produk.create')}}">tambah</a>
    <table border="1">
        <tr>
            <th>no</th>
            <th>produk</th>
            <th>stok</th>
            <th>harga</th>
            <th>aksi</th>
        </tr>
        @foreach ($produks as $item)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$item->produk}}</td>
                <td>{{$item->stok}}</td>
                <td>{{$item->harga}}</td>
                <td>
                    <a href="{{route('produk.edit', $item)}}">edit</a>
                    <form action="{{route('produk.destroy', $item)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>