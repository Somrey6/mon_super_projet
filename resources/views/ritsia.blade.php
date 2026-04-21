<div>
    <h1 style="color: #00FFFF; font-size: 30px; text-align: center">YASMINE BAC2 GL</h1>

    <div style="text-align: right; margin-bottom: 10px;">
        <a href="{{ route('projects.create') }}" style="color: blue;">+ Ajouter un projet</a>
    </div>

    <h3>Voici mes projets :</h3>
    <ul>
        @foreach ( $projets as $project )
            <li>
                <strong>{{ $project->title }}</strong> : {{ $project->description }}
                <a href="{{ route('projects.edit', $project->id) }}">Modifier</a>
            </li>
        @endforeach
    </ul>
</div>
<style>
    body{
        background: lightblue;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
    div{
        background: white;
        border-radius: 10px;
        width: 65%;
        min-height: 50%;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>

{{--@dd($projets)--}}
