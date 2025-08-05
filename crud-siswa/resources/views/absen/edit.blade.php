<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Absen</title>
</head>
<body>
    <h1>Edit Absen</h1>

    <form action="{{ route('absen.update',$absen) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" value="{{ $absen->nama }}">
        <br>
        <label for="alamat">Alamat:</label>
        <input type="text" id="alamat" name="alamat" value="{{ $absen->alamat }}">
        <br>
        <button type="submit">Edit</button>
    </form>
</body>
</html>
