<!DOCTYPE html>
<html>
<head>
    <title>Upload File TXT</title>
</head>
<body>
<h1>Pilih File TXT</h1>
<form method="POST" action="{{ route('upload.file') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="txtfile" accept=".txt" required>
    <br><br>
    <button type="submit">Upload</button>
</form>
<br>
<a href="{{ route('read') }}">Gunakan File Default</a>
</body>
</html>
