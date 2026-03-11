@extends('template')
@section('content')
    <style>
        /* Le CSS s'écrit ici */
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            background-color: #f4f4f9;
        }

        h1 { color: #2c3e50; text-transform: uppercase; }
        h2 { color: #34495e; border-left: 5px solid #3498db; padding-left: 10px; }
        h3 { color: #7f8c8d; font-style: italic; }

        p {
            line-height: 1.6;
            color: #444;
            max-width: 600px;
        }

        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s; /* Animation fluide */
        }

        button:hover {
            background-color: #2980b9;
            transform: scale(1.05); /* Grossit légèrement au survol */
        }
    </style>
    <h1>{{ $burger->name }}</h1>
    <p>{{ $burger->description }}</p>
    <p>Prix : {{ $burger->price }} FCFA</p>
    <p>Stock : {{ $burger->stock }}</p>

    @if($burger->image)
        <img src="{{ asset('storage/'.$burger->image) }}" width="200">
    @endif
    <br><br>
    <a href="{{ route('burgers.index') }}">Retour au catalogue</a>
@endsection
