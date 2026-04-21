@extends('layouts.app')

@section('content')

    <h2>Mes projets</h2>

    <br>

    <div class="card">

        <h3>Ajouter un projet</h3>

        <form method="POST" action="/projects">

            @csrf

            <input type="text" name="title" placeholder="Titre du projet" required>

            <br><br>

            <textarea name="description" placeholder="Description"></textarea>

            <br><br>

            <input type="text" name="technologies" placeholder="Technologies">

            <br><br>

            <button class="btn">Ajouter</button>

        </form>

    </div>

    <br><br>

    <h3>Liste des projets</h3>

    <br>

    @foreach($projects as $project)

        <div class="card">

            <h3>{{ $project->title }}</h3>

            <p>{{ $project->description }}</p>

            <p><b>Technologies :</b> {{ $project->technologies }}</p>

            <form method="POST" action="/projects/{{ $project->id }}">

                @csrf
                @method('DELETE')

                <button class="btn">Supprimer</button>

            </form>

        </div>

        <a href="/projects/edit/{{ $project->id }}">
            <button class="btn">Modifier</button>
        </a>

        <br>

    @endforeach

@endsection
