<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Daftar Pesan Masuk</title>
</head>
<body>
 <h1>Daftar Pesan Masuk</h1>
 @if(!empty($pesan_list) && count($pesan_list) > 0)
     @foreach($pesan_list as $baris)
         <p>
             <strong>{{ $baris->nama }}</strong> ({{ $baris->email }}) — {{ $baris->tanggal }}<br>
             {{ $baris->pesan }}
         </p>
         <hr>
     @endforeach
 @else
     <p>Belum ada pesan masuk.</p>
 @endif
</body>
</html>
