@extends('layouts.app')

@section('content')

    <h2>Messages reçus</h2>

    <br>

    @foreach($messages as $message)

        <div class="card">

            <h3>{{ $message->name }}</h3>

            <p>{{ $message->email }}</p>

            <p>{{ $message->message }}</p>

        </div>

        <br>

    @endforeach

@endsection
