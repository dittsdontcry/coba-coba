<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark py-3 ">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="pasien" herf="/pasien">Data Pasien</a>
            </li>
            <li class="nav-item">
                <a href="doktor" herf="/doktor ">Data Dokter</a>
            </li>
            <li class="nav-item">
                <a href="gallery" herf="/gallery">Data Dokumentasi</a>
            </li>
        </ul>
    </nav>

    <div class="container text-center mt-3 p-4 bg-white">
        <h1>Data Pasien</h1>
        <div class="row">
            <div class="col-sm-8 col-md-6 m-auto">
                <ol class="list-group">
                    @forelse($pasien as $val)
                    <li class="list-group-item">{{$val}}</li>
                    @empty
                    <div class="alert alert-dark d-inline-block">Tidak ada data</div>
                    @endforelse
                </ol>
            </div>
        </div>
    </div>
    <br><br><br><br><br><br><br><br><br>
    <footer class="bg-dark py-4 text-white mt-4">
        <div class="container">
            Copyright{{date("Y")}}
        </div>
    </footer>
</body>
</html>