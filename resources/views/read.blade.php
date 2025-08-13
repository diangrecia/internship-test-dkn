<!DOCTYPE html>
<html>
<head>
    <title>Read Data</title>
</head>
<body>
<h1>Data Tabungan</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(empty($headers))
    <p>Tidak ada data.</p>
@else
    <table border="1" cellpadding="5">
        <tr>
            @foreach($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
        </tr>
        @foreach($data as $row)
            <tr>
                @foreach($row as $cell)
                    <td>{{ $cell }}</td>
                @endforeach
            </tr>
        @endforeach
    </table>
@endif

<br>
<a href="{{ route('edit') }}">Edit Data</a> |
<a href="{{ route('upload.form') }}">Pilih File Lain</a> |
<a href="{{ route('reset.file') }}">Kembali ke File Default</a>
</body>
</html>
