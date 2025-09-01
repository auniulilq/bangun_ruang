<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bola</title>
</head>
<body>
    <h1>Bola</h1>
    <form action="{{ route('store_bola') }}" method="post">
        @csrf
        <label for="">Jari-jari</label>
        <input type="number" name="jari_jari">
        <br><br>
        <button type="submit">Prosess</button>
        <a href="bangun_ruang">Kembali</a>
    </form>

    <h3>Volume : {{ $volume ?? 0 }} </h3>
    <h3>Luas : {{ $luas ?? 0 }} </h3>
</body>
</html>