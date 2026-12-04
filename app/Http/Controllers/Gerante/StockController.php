<?php

namespace App\Http\Controllers\Gerante;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with('category');

        if ($request->has('search') && ! empty($request->search)) {
            $search = $request->search;
            $query->where('designation', 'like', "%{$search}%")
                ->orWhere('reference', 'like', "%{$search}%");
        }

        $produits = $query->paginate(15);
        $alertesStock = Produit::stockBas()->count();

        return view('gerante.stock.index', compact('produits', 'alertesStock'));
    }

    public function createMouvement(Produit $produit)
    {
        return view('gerante.stock.create_mouvement', compact('produit'));
    }

    public function storeMouvement(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
            'motif' => 'required|string|max:255',
        ]);

        $quantite = (int) $validated['quantite'];
        $type = $validated['type'];

        $estEnregistre = DB::transaction(function () use ($produit, $quantite, $type, $validated): bool {
            // Verrou : deux sorties simultanées ne peuvent pas faire passer le stock sous zéro
            $produit = Produit::lockForUpdate()->findOrFail($produit->id);

            if ($type === MouvementStock::TYPE_SORTIE && $produit->quantite < $quantite) {
                return false;
            }

            MouvementStock::create([
                'id_p' => $produit->id,
                'type' => $type,
                'quantite' => $quantite,
                'motif' => $validated['motif'],
                'id_ut' => Auth::guard('staff')->id(),
            ]);

            $type === MouvementStock::TYPE_ENTREE
                ? $produit->increment('quantite', $quantite)
                : $produit->decrement('quantite', $quantite);

            return true;
        });

        if (! $estEnregistre) {
            return back()->with('error', 'Quantité insuffisante en stock pour cette sortie.')->withInput();
        }

        return redirect()->route('gerante.stock.index')->with('success', 'Mouvement de stock enregistré avec succès.');
    }

    public function historique(Produit $produit)
    {
        $mouvements = $produit->mouvements()->with('auteur')->latest()->paginate(20);

        return view('gerante.stock.historique', compact('produit', 'mouvements'));
    }
}
