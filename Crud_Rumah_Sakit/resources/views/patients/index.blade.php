<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Menyesuaikan tema gelap secara manual untuk beberapa elemen */
        body {
            background-color: #1a202c; /* dark background */
            color: #f7fafc; /* light text */
        }
        a {
            color: #edf2f7; /* light link color */
        }
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #3182ce;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #63b3ed;
        }
        .btn-danger {
            background-color: #e53e3e;
            color: #fff;
        }
        .btn-danger:hover {
            background-color: #f56565;
        }
        .btn-warning {
            background-color: #f6ad55;
            color: #fff;
        }
        .btn-warning:hover {
            background-color: #fbd38d;
        }
    </style>
</head>
<body class="text-white bg-gray-900">

    <div class="container p-4 mx-auto">
        <h1 class="mb-4 text-3xl font-semibold text-center">Daftar Pasien</h1>

        <div class="flex justify-end mb-4">
            <a href="{{ route('patients.create') }}" class="btn btn-primary">Tambah Pasien</a>
        </div>

        <table class="w-full bg-gray-800 rounded-lg table-auto">
            <thead>
                <tr class="bg-gray-700">
                    <th class="px-4 py-2 text-left">No</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Jenis Kelamin</th>
                    <th class="px-4 py-2 text-left">Diagnosis</th>
                    <th class="px-4 py-2 text-left">Tanggal Masuk</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                    <tr class="hover:bg-gray-600">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $patient->name }}</td>
                        <td class="px-4 py-2">{{ $patient->email }}</td>
                        <td class="px-4 py-2">{{ $patient->gender }}</td>
                        <td class="px-4 py-2">{{ $patient->diagnosis }}</td>
                        <td class="px-4 py-2">{{ $patient->admission_date }}</td>
                        <td class="flex items-center gap-2 px-4 py-2">
                            <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
