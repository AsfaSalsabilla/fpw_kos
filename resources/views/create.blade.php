<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah penghuni</h1>
    <form action="{{ route('kos.store') }}" method="POST">
    @csrf
    <div>
        <label for="">nama</label>
        <input type="text" name="nama"><br><br>
    </div>
    <div>
        <label for="">Umur</label>
        <input type="text" name="umur"><br><br>
    </div>
    <div>
        <label for="">Jenjang</label>
        <input type="text" name="jenjang"><br><br>
    </div>
    <div>
        <button type="submit">Simpan</button>
    </div>
</form>

</body>
</html>