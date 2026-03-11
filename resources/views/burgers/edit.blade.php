@extends('template')
@section('content')
    <h1>Modifier le burger</h1>
    <form action="{{ route('burgers.update',$burger->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Nom :</label>
        <input type="text" name="name" value="{{ $burger->name }}" required>
        <br>
        <label>Prix :</label>
        <input type="number" name="price" value="{{ $burger->price }}" required>
        <br>
        <label>Description :</label>
        <textarea name="description">{{ $burger->description }}</textarea>
        <br>
        <label>Stock :</label>
        <input type="number" name="stock" value="{{ $burger->stock }}" required>
        <br>
        <label>Image :</label>
        <input type="file" name="image"><br>
        @if($burger->image)
            <img src="{{ asset('storage/'.$burger->image) }}" width="150">
        @endif
        <br><br>

        <button type="submit">Modifier</button>
    </form>
@endsection
