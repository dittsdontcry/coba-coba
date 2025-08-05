<!DOCTYPE html>
<html lang="en" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="text-white bg-gray-900 dark:bg-gray-900 dark:text-white">

    <div class="container p-4 mx-auto">
        <h1 class="mb-4 text-3xl font-bold text-center">Tambah Pasien</h1>

        <form action="{{ route('patients.store') }}" method="POST" class="p-6 space-y-6 bg-gray-800 rounded-lg shadow-lg">
            @csrf
            <!-- Input untuk Nama -->
            <div class="mb-4">
                <label for="name" class="block text-lg">Nama</label>
                <input type="text" id="name" name="name" class="w-full p-3 mt-1 bg-gray-700 border border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Input untuk Email -->
            <div class="mb-4">
                <label for="email" class="block text-lg">Email</label>
                <input type="email" id="email" name="email" class="w-full p-3 mt-1 bg-gray-700 border border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Input untuk Jenis Kelamin -->
            <div class="mb-4">
                <label for="gender" class="block text-lg">Jenis Kelamin</label>
                <select id="gender" name="gender" class="w-full p-3 mt-1 bg-gray-700 border border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Input untuk Diagnosis -->
            <div class="mb-4">
                <label for="diagnosis" class="block text-lg">Diagnosis</label>
                <input type="text" id="diagnosis" name="diagnosis" class="w-full p-3 mt-1 bg-gray-700 border border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Input untuk Tanggal Masuk -->
            <div class="mb-4">
                <label for="admission_date" class="block text-lg">Tanggal Masuk</label>
                <input type="date" id="admission_date" name="admission_date" class="w-full p-3 mt-1 bg-gray-700 border border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" class="w-full p-3 font-semibold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Simpan</button>
        </form>
    </div>

</body>
</html>
