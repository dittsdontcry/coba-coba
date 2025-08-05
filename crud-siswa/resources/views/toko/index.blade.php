<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>toko</h1>
    <a href="{{route('toko.create')}}">tambah</a>
    <table border="2">
        <tr>
            <th>no</th>
            <th>buah</th>
            <th>harga</th>
            <th>stok</th>
            <th>aksi</th>
        </tr>
        @foreach ($tokos as $item)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$item->buah}}</td>
                <td>{{$item->harga}}</td>
                <td>{{$item->stok}}</td>
                <td>
                    <a href="{{route('toko.edit', $item)}}">edit</a>
                    <form action="{{route('toko.destroy', $item)}}" method="POST">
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