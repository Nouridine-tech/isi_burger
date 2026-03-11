<?php

namespace App\Http\Controllers;

use App\Models\Burger;
use Illuminate\Http\Request;

class BurgerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $burgers = Burger::all();
        return view('burgers.index', compact('burgers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('burgers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validation des champs
        $request->validate([
           'name' => 'required|string|max:255',
           'price' => 'required|numeric',
           'description' => 'nullable|string',
           'stock' => 'required|integer',
           'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        //Gestion upload image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        //Création burger
        $burger = new Burger();
        $burger->name = $request->name;
        $burger->price = $request->price;
        $burger->description = $request->description;
        $burger->stock = $request->stock;
        $burger->image = $imagePath;
        $burger->save();
        return redirect()->route('burgers.index')->with('success', 'Burger ajouté avec succées !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $burger = Burger::findOrFail($id);
        return view('burgers.show', compact('burger'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $burger = Burger::findOrFail($id);
        return view('burgers.edit', compact('burger'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $burger = Burger::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'stock' => 'required|integer',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        //Upload nouvelle image si elle existe
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }
        $burger->name = $request->name;
        $burger->price = $request->price;
        $burger->description = $request->description;
        $burger->stock = $request->stock;
        $burger->image = $imagePath;
        $burger->save();
        return redirect()->route('burgers.index')->with('success','Burger modifié avec succées !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $burger = Burger::findOrFail($id);
        //Supprimer l'image si elle existe
        if ($burger->image) {
            \Storage::disk('public')->delete($burger->image);
        }
        $burger->delete();
        return redirect()->route('burgers.index')->with('success','Burger Supprimer avec succées');
    }
}
