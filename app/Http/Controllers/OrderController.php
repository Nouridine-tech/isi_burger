<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\Burger;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Récupérer tous les burgers
        $burgers = Burger::all();
        return view('orders.create', compact('burgers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $order = Order::create([
            'client_name' => $request->client_name,
            'client_phone' => $request->client_phone,
            'status' => 'en_attente',
            'total_amount' => 0
        ]);
        $total = 0;

        //Parcourir les burgers selectionnés
        foreach ($request->quantities as $burger_id => $quantity) {
            if ($quantity > 0)
            {
                $burger = Burger::find($burger_id);
                //Créer item de commande
               OrderItem::create([
                   'order_id' => $order->id,
                   'burger_id' => $burger_id,
                   'quantity' => $quantity,
                   'price' => $burger->price,
               ]);
               $total += $quantity * $burger->price;
            }
        }
        //mettre a jour le total
        $order->update(['total_amount' => $total]);
        $order->save();
        return redirect()->route('orders.index')->with('success', 'Order created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::with('items.burger')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
