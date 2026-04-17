<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Bookshelf</h1>

    @foreach ($bookshelves as $shelf)
        <p>Code rak buku : {{ $shelf->code  }}</p>
        <p>Nama rak buku : {{ $shelf->name  }}</p>
    @endforeach
</body>
</html>