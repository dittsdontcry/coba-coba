<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1a202c; /* Dark background */
            color: #f7fafc; /* Light text */
        }
        label {
            font-weight: bold;
        }
        .btn {
            padding: 10px 15px;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #362597;
        }
        input, select {
            background-color: #1a202c; /* Dark input */
            color: #f7fafc; /* Light text */
        }
    </style>
</head>
<body class="bg-gray-900">

    <div class="container max-w-3xl p-6 mx-auto mt-10 bg-gray-800 rounded-lg shadow-md">
        <h1 class="mb-6 text-3xl font-bold text-center text-white">Edit Pasien</h1>

        <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-4">
                <label for="name" class="block text-lg text-gray-300">Nama</label>
                <input type="text" id="name" name="name" value="{{ $patient->name }}" class="w-full p-3 mt-2 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Jenis Kelamin -->
            <div class="mb-4">
                <label for="gender" class="block text-lg text-gray-300">Jenis Kelamin</label>
                <select id="gender" name="gender" class="w-full p-3 mt-2 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="Laki-laki" {{ $patient->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $patient->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <!-- Diagnosis -->
            <div class="mb-4">
                <label for="diagnosis" class="block text-lg text-gray-300">Diagnosis</label>
                <input type="text" id="diagnosis" name="diagnosis" value="{{ $patient->diagnosis }}" class="w-full p-3 mt-2 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Tanggal Masuk -->
            <div class="mb-4">
                <label for="admission_date" class="block text-lg text-gray-300">Tanggal Masuk</label>
                <input type="date" id="admission_date" name="admission_date" value="{{ $patient->admission_date }}" class="w-full p-3 mt-2 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-lg text-gray-300">Email</label>
                <input type="email" id="email" name="email" value="{{ $patient->email }}" class="w-full p-3 mt-2 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Button Simpan -->
            <button type="submit" class="w-full p-3 font-semibold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-green-500">Simpan</button>
        </form>
    </div>

</body>
</html>

