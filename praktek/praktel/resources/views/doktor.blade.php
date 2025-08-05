<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="(link unavailable)" rel="stylesheet">
  <script src="(link unavailable)"></script>
</head>
<body>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark py-3">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a href="pasien">Data Pasien</a>
      </li>
      <li class="nav-item">
        <a href="doktor">Data Dokter</a>
      </li>
      <li class="nav-item">
        <a href="gallery">Data Dokumentasi</a>
      </li>
    </ul>
  </nav>
  <div class="container text-center mt-3 p-4 bg-white">
    <h1>Data Dokter</h1>
    <div class="row">
      <div class="col-sm-8 col-md-6 m-auto">
        <ol class="list-group">
          @forelse($doktor as $val)
            <li class="list-group-item">{{$val}}</li>
          @empty
            <div class="alert alert-dark d-inline-block">Tidak ada data</div>
          @endforelse
        </ol>
      </div>
    </div>
  </div>
  <footer class="bg-dark py-4 text-white mt-7">
    <div class="container">
      Copyright {{ date("Y") }}
    </div>
  </footer>
</body>
</html>
