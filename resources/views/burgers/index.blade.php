@extends('template')
@section('content')
    <style>
        /* --- Conteneur principal (Horizontal) --- */
        div {
            display: flex;
            align-items: center;
            justify-content: space-between; /* Espace les éléments aux extrémités */
            flex-wrap: wrap; /* S'adapte sur mobile */

            background-color: #2c2c2c; /* Look restaurant sombre */
            padding: 20px 40px;
            margin: 20px auto;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            max-width: 1000px;
        }

        /* --- Titres --- */
        h1 { color: #f1c40f; text-transform: uppercase; margin: 0; font-size: 1.8rem; }
        h2 { color: #e67e22; margin: 0; }
        h3 { color: #bdc3c7; font-size: 1rem; margin: 0; }

        /* --- Paragraphe (Description) --- */
        p { color: white; max-width: 250px; font-size: 0.9rem; margin: 0 15px; }

        /* --- Image (Le Burger) --- */
        img {
            height: 80px; /* Petite taille pour l'alignement horizontal */
            width: auto;
            border-radius: 10px;
            border: 2px solid #f1c40f;
        }

        /* --- Lien --- */
        a { color: #f1c40f; text-decoration: none; font-weight: bold; border-bottom: 1px dashed; }
        a:hover { color: #e67e22; }

        /* --- Bouton (Commander) --- */
        button {
            background-color: #e67e22;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px; /* Bouton arrondi */
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover { background-color: #d35400; transform: scale(1.1); }

    </style>

    <h1>Liste des burgers</h1>
    <a href="{{route('burgers.create')}}" class="btn">Ajouter burger</a>
    <br><br>
    @if(session('success'))
        <p style="color: green">{{session('success')}}</p>
    @endif
    @foreach($burgers as $b)
        <div style="border: 1px solid #000; margin: 10px; padding: 10px">
            <h2 style="color:blue;">{{$b->name}}</h2>
            <p>{{$b->description}}</p>
            <p>Prix : {{$b->price}} FCFA</p>
            <p>Stock : {{$b->stock}}</p>

            @if($b->image)
                <img src="{{asset('storage/'.$b->image)}}" width="150">
            @endif

            <a href="{{ route('burgers.show',$b->id) }}">Détails</a>
            <a href="{{ route('burgers.edit',$b->id) }}">Modifier</a>
            <form action="{{ route('burgers.destroy',$b->id) }}" method="POST" style="display: inline">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </div>
    @endforeach

@endsection
