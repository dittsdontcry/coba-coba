<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>absen</h1>

    <a href="{{route('absen.create')}}">absen</a>
    
<table>
    <tr>
        <th>no</th>
        <th>nama</th>
        <th>alamat</th>
        <th>aksi</th>
    </tr>
    @foreach ($absens as $data)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$data->nama}}</td>
            <td>{{$data->alamat}}</td>
            <td>
                <a href="{{route('absen.edit', $data)}}">edit</a>
                <form action="{{route('absen.destroy', $data)}}" method="POST">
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