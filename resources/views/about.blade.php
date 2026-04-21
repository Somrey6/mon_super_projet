@extends('layouts.app')

@section('content')

    <style>

        .skills{

            display:flex;
            gap:20px;
            margin-bottom:30px;

        }

        .skill-btn{

            background:#385144;
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:30px;
            cursor:pointer;

            transition:0.3s;

        }

        .skill-btn:hover{

            background:#c2d8c4;
            color:#385144;

        }

        .skill-box{

            background:#c2d8c4;

            padding:25px;

            border-radius:60px;

            transition:0.5s;

            max-height:80px;

            overflow:hidden;

        }

        .skill-box.open{

            max-height:300px;

        }

    </style>

    <h2>Mes compétences</h2>

    <br>

    <div class="skills">

        <button class="skill-btn" onclick="openSkill('prog')">
            Programmation
        </button>

        <button class="skill-btn" onclick="openSkill('music')">
            Rap conscient
        </button>

        <button class="skill-btn" onclick="openSkill('cosmo')">
            Cosmologie
        </button>

        <button class="skill-btn" onclick="openSkill('games')">
            Jeux de réflexion
        </button>

    </div>


    <div id="prog" class="skill-box">

        <h3>Programmation Web & Mobile</h3>

        <p>

            Je développe mes compétences en programmation
            à travers différents projets utilisant
            HTML, CSS, PHP et Laravel.

            Mon objectif est de construire des applications
            utiles et performantes.

        </p>

    </div>


    <br>

    <div id="music" class="skill-box">

        <h3>Rap conscient</h3>

        <p>

            La musique est un moyen pour moi
            d'exprimer des idées, des réflexions
            et des émotions.

            Le rap conscient me permet
            de transmettre des messages
            et de raconter des histoires.

        </p>

    </div>


    <br>

    <div id="cosmo" class="skill-box">

        <h3>Cosmologie</h3>

        <p>

            La cosmologie est l'étude de l'univers.
            Je m'intéresse particulièrement aux mystères
            de l'espace, aux théories sur l'origine
            et l'évolution de l'univers.

        </p>

    </div>


    <br>

    <div id="games" class="skill-box">

        <h3>Jeux de réflexion</h3>

        <p>

            Les échecs et les jeux stratégiques
            développent la logique, la patience
            et la capacité d'analyse.

        </p>

    </div>


    <script>

        function openSkill(id){

            let box = document.getElementById(id)

            box.classList.toggle("open")

        }

    </script>

@endsection
