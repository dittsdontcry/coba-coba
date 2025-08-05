<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
</head>
<body>
    <h2>Edit Siswa</h2>
    <form action="{{ route('student.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="name">Nama:</label><br>
        <input type="text" id="name" name="name" value="{{ $student->name }}" required><br><br>
        
        <label for="class">Kelas:</label><br>
        <select id="class" name="class" required>
            <option value="10" {{ $student->class == '10' ? 'selected' : '' }}>10</option>
            <option value="11" {{ $student->class == '11' ? 'selected' : '' }}>11</option>
        </select><br><br>
        
        <label for="phone">Nomor Telepon:</label><br>
        <input type="text" id="phone" name="phone" value="{{ $student->phone }}" required><br><br>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>
