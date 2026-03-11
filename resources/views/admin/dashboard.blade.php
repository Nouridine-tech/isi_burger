@extends('template')
@section('content')

    <div class="container">
        <h1 class="title">Dashboard - ISI Burger</h1>
        <div class="cards">
            <div class="card">
                <h3>Burgers</h3>
                <p>{{ $burgers }}</p>
            </div>
            <div class="card">
                <h3>Commandes</h3>
                <p>{{ $orders }}</p>
            </div>
            <div class="card">
                <h3>Revenus</h3>
                <p>{{ $revenue }}</p>
            </div>
        </div>
    </div>
    <style>
        .container{
            padding: 40px;
        }
        .title{
            text-align: center;
            margin-bottom: 40px;
        }
        .cards{
            display: flex;
            justify-content: center;
            gap: 30px;
        }
        .card{
            background: #f5f5f5;
            padding: 30px;
            width: 200px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        .card h3{
            margin-bottom: 10px;
        }
        .card p{
            font-size: 30px;
            font-weight: bold;
        }
    </style>

@endsection
