<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Limas Segi Empat</title>
</head>
<body>
    <h1>Limas Segi Empat</h1>
    <form action="{{ route('store_limas') }}" method="post">
        @csrf
        <label for="">Alas</label>
        <input type="number" name="alas">
        <label for="">Tinggi</label>
        <input type="number" name="tinggi">
        <br><br>
        <button type="submit">Prosess</button>
        <a href="bangun_ruang">Kembali</a>
    </form>

    <h3>Volume : {{ $volume ?? 0 }} </h3>
    <h3>Luas : {{ $luas ?? 0 }} </h3>
</body>
</html>