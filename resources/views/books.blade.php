<!DOCTYPE html>
<html>
<head>
    <title>Data Genre & Author</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h2>Data Genre</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Genre</th>
        </tr>
        @foreach ($genres as $genre)
        <tr>
            <td>{{ $genre['id'] }}</td>
            <td>{{ $genre['name'] }}</td>
        </tr>
        @endforeach
    </table>

    <h2>Data Author</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Author</th>
        </tr>
        @foreach ($authors as $author)
        <tr>
            <td>{{ $author['id'] }}</td>
            <td>{{ $author['name'] }}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>