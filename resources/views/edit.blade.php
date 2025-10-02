<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit penghuni</h1>
    <form action="{{ route('kos.update', $kos->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="nama" value="{{ $kos->nama }}"><br>
    <input type="text" name="umur" value="{{ $kos->umur }}"><br>
    <input type="text" name="jenjang" value="{{ $kos->jenjang }}"><br>
    <button type="submit">Update</button>
</form>

</body>
</html>