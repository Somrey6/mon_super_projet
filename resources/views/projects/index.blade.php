<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1 style="color:aquamarine",>Bienvenue chez le centurion</h1>



    Voici mes projets
<ul>
    @foreach ( $projects as $project )
        <li>
            {{ $project }}
        </li>
    @endforeach
</ul>
</body>
</html>
