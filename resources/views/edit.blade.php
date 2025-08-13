<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Tabungan</title>
</head>
<body>
<h1>Edit Data Tabungan</h1>

<form action="{{ route('update') }}" method="POST">
    @csrf
    @if(empty($headers))
        <p>Tidak ada data untuk diedit.</p>
    @else
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    @foreach($headers as $index => $header)
                        <th>
                            <input type="text" name="header[{{ $index }}]" value="{{ $header }}" readonly>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($data as $rowIndex => $row)
                    <tr>
                        @foreach($row as $colIndex => $col)
                            <td>
                                <input type="text" name="data[{{ $rowIndex }}][{{ $colIndex }}]" value="{{ $col }}">
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <button type="submit">Simpan</button>
    @endif
</form>

<br>
<a href="{{ route('read') }}">Kembali</a>
</body>
</html>
