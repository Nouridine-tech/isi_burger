@extends('template')
@section('content')

    <h1>Liste des commandes</h1>

    <a href="{{ route('orders.create') }}">Nouvelle commande</a>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Téléphone</th>
            <th>Statut</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        @foreach($orders as $o)

            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->client_name }}</td>
                <td>{{ $o->client_phone }}</td>
                <td>{{ $o->status }}</td>
                <td>{{ $o->total_amount }} FCFA</td>
                <td>
                    <a href="{{ route('orders.show',$o->id) }}">
                        voir
                    </a>
                </td>
            </tr>

        @endforeach
    </table>

@endsection
