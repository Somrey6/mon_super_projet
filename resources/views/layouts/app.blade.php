<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <title>Portfolio - Ritsia</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Segoe UI;
        }

        body{

            background:#f8f5f2;
            color:#385144;

        }

        /* HEADER */

        header{

            padding:60px 10%;
            display:flex;
            justify-content:space-between;
            align-items:center;

        }

        /* NOM */

        .name{

            font-size:38px;
            font-weight:bold;
            line-height:1.2;

        }

        .name span:nth-child(odd){
            color:#385144;
        }

        .name span:nth-child(even){
            color:#c2d8c4;
        }

        /* MATRICULE */

        .matricule{

            margin-top:10px;
            color:#385144;
            font-weight:600;

        }

        /* DESCRIPTION */

        .description{

            margin-top:15px;
            max-width:450px;
            line-height:1.6;

        }

        /* PHOTO */

        .photo{

            width:230px;
            height:320px;
            background:#c2d8c4;
            border-radius:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;

            box-shadow:0 10px 30px rgba(0,0,0,0.1);

        }

        .photo img{

            width:100%;
            height:100%;
            object-fit:cover;

        }

        /* NAVBAR */

        nav{

            width:80%;
            margin:auto;
            margin-top:30px;

            background:#385144;

            padding:15px 40px;

            border-radius:60px;

            display:flex;
            justify-content:center;
            gap:40px;

            box-shadow:0 10px 20px rgba(0,0,0,0.15);

        }

        /* NAV LINKS */

        nav a{

            color:#f8f5f2;
            text-decoration:none;
            font-weight:600;
            transition:0.3s;

        }

        nav a:hover{

            color:#c2d8c4;
            transform:scale(1.1);

        }

        /* CONTAINER */

        .container{

            width:80%;
            margin:auto;
            margin-top:60px;
            min-height:400px;

        }

        /* CARD */

        .card{

            background:#c2d8c4;

            padding:30px;

            border-radius:40px;

            backdrop-filter:blur(10px);

            box-shadow:0 10px 30px rgba(0,0,0,0.1);

        }

        /* FOOTER */

        footer{

            margin-top:100px;
            background:#385144;
            color:white;
            text-align:center;
            padding:30px;

        }

        /* BOUTONS */

        .btn{

            background:#385144;
            color:white;
            padding:10px 25px;
            border:none;
            border-radius:30px;
            cursor:pointer;

            transition:0.3s;

        }

        .btn:hover{

            background:#c2d8c4;
            color:#385144;

        }

    </style>

</head>

<body>

<header>

    <div>

        <div class="name">

            <span>R</span><span>I</span><span>T</span><span>S</span><span>I</span><span>A</span>
            <br>
            <span>M</span><span>U</span><span>L</span><span>U</span><span>M</span><span>B</span><span>A</span>
            <br>
            <span>M</span><span>W</span><span>I</span><span>M</span><span>B</span><span>A</span>

        </div>

        <div class="matricule">

            Matricule : 2024023053

        </div>

        <div class="description">

            Étudiant passionné par la programmation web et mobile,
            le rap conscient, la cosmologie et les jeux de réflexion
            comme les échecs. J’aime construire des projets
            technologiques et développer ma créativité.

        </div>

    </div>


    <div class="photo">

        <img src="/images/photo.jpg">

    </div>

</header>


<nav>

    <a href="/">Accueil</a>
    <a href="/about">A propos</a>
    <a href="/projects">Projets</a>
    <a href="/contact">Contact</a>
    <a href="/messages">Messages</a>

</nav>


<div class="container">

    @yield('content')

</div>


<footer>

    Portfolio Laravel — Ritsia Mulumba Mwimba

</footer>

</body>
</html>
