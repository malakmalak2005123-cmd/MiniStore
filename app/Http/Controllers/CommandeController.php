<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index() {
        $commandes = Commande::with('client')->get();
        return view('commandes.index', compact('commandes'));
    }

    public function create() {
        $clients = Client::all();
        $products = Product::where('quantity', '>', 0)->get();
        return view('commandes.create', compact('clients', 'products'));
    }

    public function store(Request $request) {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            $commande = Commande::create(['client_id' => $request->client_id, 'total' => 0]);
            $total = 0;

            foreach ($request->products as $product_id) {
                $product = Product::find($product_id);
                $quantity = $request->quantities[$product_id] ?? 0;

                if ($product->quantity < $quantity) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                $product->decrement('quantity', $quantity);
                $commande->products()->attach($product->id, ['quantity' => $quantity]);
                $total += $product->price * $quantity;
            }

            $commande->update(['total' => $total]);
        });

        return redirect()->route('commandes.index')->with('success', 'Commande créée avec succès');
    }

    public function show($id) {
        $commande = Commande::with('client', 'products')->findOrFail($id);
        return view('commandes.show', compact('commande'));
    }

    public function destroy($id) {
        $commande = Commande::with('products')->findOrFail($id);

        DB::transaction(function () use ($commande) {
            foreach ($commande->products as $product) {
                $product->increment('quantity', $product->pivot->quantity);
            }
            $commande->delete();
        });

        return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès');
    }
}
