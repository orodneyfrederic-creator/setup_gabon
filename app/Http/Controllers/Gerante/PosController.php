<?php

namespace App\Http\Controllers\Gerante;

use App\Http\Controllers\Controller;
use App\Models\LigneVentePos;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\VentePos;
use App\Services\NegociationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Affiche l'interface de la caisse avec le catalogue de produits.
     */
    public function index(Request $request, NegociationService $negociationService)
    {
        $search = $request->input('search');

        $produits = Produit::query()
            ->when($search, fn ($q) => $q->where(fn ($recherche) => $recherche->where('designation', 'like', "%{$search}%")
                ->orWhere('reference', 'like', "%{$search}%")))
            ->where('quantite', '>', 0)
            ->with(['category', 'marque'])
            ->orderBy('designation')
            ->get();

        // Prix le plus bas qu'une remise peut atteindre, affiché au vendeur et revérifié à l'encaissement
        $prixMinimums = $produits->mapWithKeys(fn (Produit $produit) => [$produit->id => $negociationService->prixMinimumRemise($produit)]);

        return view('gerante.pos.index', compact('produits', 'search', 'prixMinimums'));
    }

    /**
     * Enregistre la vente, déduit le stock et redirige vers le reçu.
     *
     * Le navigateur n'envoie que le produit, la quantité et, éventuellement, une remise :
     * le prix vient toujours du catalogue. Une remise ne peut pas dépasser la remise maximale
     * du produit (ou de sa catégorie) ni descendre sous le prix d'achat, et son motif est obligatoire.
     */
    public function store(Request $request, NegociationService $negociationService)
    {
        $request->validate([
            'panier' => 'required|string',
            'methode_paiement' => 'required|string|in:Especes,Carte,Mobile Money',
        ]);

        $panier = json_decode($request->input('panier'), true);

        if (empty($panier) || ! is_array($panier)) {
            return back()->withErrors(['panier' => 'Le panier est vide.']);
        }

        DB::beginTransaction();

        try {
            $lignes = [];
            $montantTotal = 0;

            foreach ($panier as $item) {
                $produit = Produit::with('category')->lockForUpdate()->find((int) ($item['id'] ?? 0));
                $quantite = (int) ($item['quantite'] ?? 0);

                if (! $produit || $quantite < 1) {
                    DB::rollBack();

                    return back()->withErrors(['panier' => 'Le panier contient un article invalide. Videz-le et recommencez.']);
                }

                if ($produit->quantite < $quantite) {
                    DB::rollBack();

                    return back()->withErrors([
                        'panier' => "Stock insuffisant pour : {$produit->designation} (disponible : {$produit->quantite})",
                    ]);
                }

                $prixCatalogue = (int) $produit->prix_unitaire;
                $prixFinal = $prixCatalogue;
                $motifRemise = null;
                $prixDemande = isset($item['prix_remise']) && $item['prix_remise'] !== '' ? (int) $item['prix_remise'] : null;

                if ($prixDemande !== null && $prixDemande < $prixCatalogue) {
                    $prixMinimum = $negociationService->prixMinimumRemise($produit);
                    $motifRemise = trim((string) ($item['motif_remise'] ?? ''));

                    if ($prixDemande < $prixMinimum) {
                        DB::rollBack();

                        return back()->withErrors([
                            'panier' => "Remise trop forte pour {$produit->designation} : le prix ne peut pas descendre sous ".number_format($prixMinimum, 0, ',', ' ').' FCFA.',
                        ]);
                    }

                    if ($motifRemise === '') {
                        DB::rollBack();

                        return back()->withErrors(['panier' => "Indiquez le motif de la remise accordée sur {$produit->designation}."]);
                    }

                    $prixFinal = $prixDemande;
                    $motifRemise = mb_substr($motifRemise, 0, 255);
                }

                $lignes[] = compact('produit', 'quantite', 'prixCatalogue', 'prixFinal', 'motifRemise');
                $montantTotal += $prixFinal * $quantite;
            }

            $vente = VentePos::create([
                'numero' => 'POS-'.strtoupper(uniqid()),
                'montant_total' => $montantTotal,
                'methode_paiement' => $request->input('methode_paiement'),
                'id_ut' => auth('staff')->id(),
            ]);

            foreach ($lignes as $ligne) {
                $produit = $ligne['produit'];

                LigneVentePos::create([
                    'id_vente_pos' => $vente->id,
                    'id_p' => $produit->id,
                    'designation' => $produit->designation,
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => $ligne['prixFinal'],
                    'prix_catalogue_unitaire' => $ligne['prixCatalogue'],
                    'prix_final_unitaire' => $ligne['prixFinal'],
                    'total_ligne' => $ligne['prixFinal'] * $ligne['quantite'],
                    'motif_remise' => $ligne['motifRemise'],
                ]);

                $produit->decrement('quantite', $ligne['quantite']);

                MouvementStock::create([
                    'id_p' => $produit->id,
                    'type' => 'sortie',
                    'quantite' => $ligne['quantite'],
                    'motif' => "Vente Caisse (POS) — {$vente->numero}",
                    'id_ut' => auth('staff')->id(),
                ]);
            }

            DB::commit();

            return redirect()->route('gerante.pos.receipt', $vente->id)
                ->with('success', 'Vente enregistrée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return back()->withErrors(['panier' => 'La vente n\'a pas pu être enregistrée à cause d\'une erreur technique. Réessayez.']);
        }
    }

    /**
     * Affiche le reçu de la vente.
     */
    public function receipt($id)
    {
        $vente = VentePos::with(['lignes.produit', 'staff'])->findOrFail($id);

        return view('gerante.pos.receipt', compact('vente'));
    }
}
