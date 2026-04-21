<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schoolse - Gestion Scolaire</title>


</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">

   <h1>Postalven</h1>
   <img src="images/give.jpg" width="200",h alt="photo">
   <p>Bienvenue chez Postalven. Le leader du colis en france</p>

   @if($nbParcels > 0)
       <p>il y'a actuellement colis {{$nbParcels}} en traitement</p>
   @else
       <p>il n'y a aucun  colis</p>
   @endif
   <a href="{{url ('/register')}}">Enregistrer un nouveau colis</a>




</body>
</html>
