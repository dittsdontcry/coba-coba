<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
</head>
<body>
    <h2>Tambah Siswa</h2>
    <form action="{{ route('student.store') }}" method="POST">
        @csrf
        <label for="name">Nama:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        
        <label for="class">Kelas:</label><br>
        <select id="class" name="class" required>
            <option value="10">10</option>
            <option value="11">11</option>
        </select><br><br>
        
        <label for="phone">Nomor Telepon:</label><br>
        <input type="text" id="phone" name="phone" required><br><br>
        
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
