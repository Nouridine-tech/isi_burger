@extends('template')

@section('content')

    <h1>Liste des paiements</h1>
    <a href="{{ route('payments.create') }}">Nouveau paiement</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Commande</th>
            <th>Montant</th>
            <th>Date</th>
        </tr>

        @foreach($payments as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->order_id }}</td>
                <td>{{ $p->amount }}</td>
                <td>{{ $p->paid_at }}</td>
            </tr>
        @endforeach
    </table>

@endsection
