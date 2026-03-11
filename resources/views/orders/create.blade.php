@extends('template')

@section('content')

    <h1>Nouvelle commande</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label>Nom client</label>
        <input type="text" name="client_name">

        <br><br>

        <label>Téléphone</label>
        <input type="text" name="client_phone">

        <br><br>

        <h3>Choisir les burgers</h3>

        @foreach($burgers as $b)
            <div>
                <label>
                    {{ $b->name }}
                    ({{ $b->price }} FCFA)
                </label>

                <input type="number" name="quantities[{{ $b->id }}]" value="0" min="0">
            </div>
        @endforeach

        <br><br>

        <button type="submit">Commander</button>
    </form>

@endsection
