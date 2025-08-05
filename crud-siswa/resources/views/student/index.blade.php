<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
</head>
<body>
    <h2>Daftar Siswa</h2>
    <a href="{{ route('student.create') }}">Tambah Siswa</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Nomor Telepon</th>
            <th>Aksi</th>
        </tr>
        @foreach ($students as $data)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $data->name }}</td>
            <td>{{ $data->class }}</td>
            <td>{{ $data->phone }}</td>
            <td>
                <a href="{{ route('student.edit', $data) }}">Edit</a>
                <form action="{{ route('student.destroy', $data) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
