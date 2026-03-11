@extends('template')

@section('content')

    <h2>Nouveau paiement</h2>
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <label>Commande</label>
        <select name="order_id">
            @foreach($orders as $o)
                <option value="{{ $o->id }}">
                    Commande #{{ $o->id }}
                    ({{ $o->total_amount }} FCFA)
                </option>
            @endforeach
        </select>
        <br><br>
        <label>Montant</label>
        <input type="number" name="amount">
        <br><br>
        <button type="submit">Valider paiement</button>
    </form>

@endsection
