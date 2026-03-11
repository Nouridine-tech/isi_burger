@extends('template')
@section('content')

    <h1>Ajouter un burger</h1>
    <form action="{{route('burgers.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nom :</label>
        <input type="text" name="name" required>
        <br>
        <label>Prix :</label>
        <input type="number" name="price" required>
        <br>
        <label>Description :</label>
       <textarea name="description"></textarea>
        <br>
        <label>Stock :</label>
        <input type="number" name="stock" required>
        <br>
        <label>Image :</label>
        <input type="file" name="image">
        <br><br>

        <button type="submit">Ajouter</button>
    </form>
@endsection
