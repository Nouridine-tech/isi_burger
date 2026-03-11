@extends('template')

@section('content')
    <h2>Burgers commandés</h2>
    <table border="1">

        <thead>
        <tr>
            <th>Burger</th>
            <th>Quantité</th>
            <th>Prix</th>
        </tr>
        </thead>

        <tbody>
        @foreach($order->items as $i)
            <tr>
                <td>{{ $i->burger->name }}</td>
                <td>{{ $i->quantity }}</td>
                <td>{{ $i->price }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
