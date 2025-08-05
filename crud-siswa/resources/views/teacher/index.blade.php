<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">nama</th>
            <th scope="col">pelajaran</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($teacher as $item)
            <tr>
                <th scope="col">{{ $loop->iteration }}</th>
                <td>{{$teacher->nama}}</td>
                <td>{{$teacher->pelajaran}}</td>
            </tr>
        @endforeach
    </tbody>
</table>