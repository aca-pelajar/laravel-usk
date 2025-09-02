<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Kurang</h1>
    <a href="{{url('/coba')}}">Kembali</a>
    <form action="{{route('kurang.store')}}" method="post">
        @csrf
        <label for="">Angka 1</label>
        <input type="number" name="angka1"><br><br>
        <label for="">Angka 2</label>
        <input type="number" name="angka2"><br><br>
        <button type="submit">Count</button>
    </form>
    <span>Hasilnya Adalah {{$total}}</span>
</body>
</html>

