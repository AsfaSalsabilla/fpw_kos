    <!DOCTYPE html>
<html>
<head>
    <title>Daftar kos</title>
</head>
<body>
    <h1>Daftar penghuni kos</h1>
    <a href="{{ route('kos.create') }}"><button>Tambah Penghuni</button></a>
    <table border="1">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenjang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $kos)
            <tr>
                <td>{{ $kos->nama }}</td>
                <td>{{ $kos->umur }}</td>
                <td>{{ $kos->jenjang }}</td>
                <td>
                    <a href="{{ route('kos.edit', $kos->id) }}">Edit</a>
                    <form action="{{ route('kos.destroy', $kos->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>