@extends('layouts.app')

@section('content')

    <h2>Modifier un projet</h2>

    <br>

    <div class="card">

        <form method="POST" action="/projects/{{ $project->id }}">

            @csrf
            @method('PUT')

            <input type="text" name="title" value="{{ $project->title }}">

            <br><br>

            <textarea name="description">{{ $project->description }}</textarea>

            <br><br>

            <input type="text" name="technologies" value="{{ $project->technologies }}">

            <br><br>

            <button class="btn">Mettre à jour</button>

        </form>

    </div>

@endsection
