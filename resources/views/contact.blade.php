@extends('layouts.app')

@section('content')

    <h2>Contact</h2>

    <div class="card">

        <form method="POST" action="/contact">

            @csrf

            <input type="text" name="name" placeholder="Nom">

            <br><br>

            <input type="email" name="email" placeholder="Email">

            <br><br>

            <textarea name="message" placeholder="Message"></textarea>

            <br><br>

            <button class="btn">Envoyer</button>

        </form>

    </div>

@endsection
