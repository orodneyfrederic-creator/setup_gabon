<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Marque;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MouvementStockTest extends TestCase
{
    use RefreshDatabase;

    private Staff $vendeur;

    private Produit $produit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->vendeur = Staff::create(['email' => 'vendeur@setup.ga', 'passwd' => 'vendeur2026', 'role' => 'vendeur']);
        $this->produit = Produit::create([
            'designation' => 'HP Probook 440 G8',
            'prix_unitaire' => 465000,
            'quantite' => 5,
            'reference' => 'LAP-HP-001',
            'id_cat' => Category::create(['nom' => 'Ordinateurs portables'])->id,
            'id_m' => Marque::create(['nom' => 'HP'])->id,
        ]);
    }

    public function test_une_entree_de_stock_augmente_la_quantite_et_trace_son_auteur(): void
    {
        $this->actingAs($this->vendeur, 'staff')
            ->post(route('gerante.stock.store_mouvement', $this->produit), ['type' => 'entree', 'quantite' => 3, 'motif' => 'Réception fournisseur'])
            ->assertSessionHas('success');

        $this->assertSame(8, $this->produit->fresh()->quantite);
        $mouvement = MouvementStock::sole();
        $this->assertSame('entree', $mouvement->type);
        $this->assertSame($this->vendeur->id_staff, $mouvement->id_ut);
    }

    public function test_une_sortie_superieure_au_stock_est_refusee(): void
    {
        $this->actingAs($this->vendeur, 'staff')
            ->post(route('gerante.stock.store_mouvement', $this->produit), ['type' => 'sortie', 'quantite' => 9, 'motif' => 'Casse'])
            ->assertSessionHas('error');

        $this->assertSame(5, $this->produit->fresh()->quantite);
        $this->assertSame(0, MouvementStock::count());
    }

    public function test_une_vente_en_caisse_trace_le_vendeur_dans_l_historique(): void
    {
        $this->actingAs($this->vendeur, 'staff')->post(route('gerante.pos.store'), [
            'panier' => json_encode([['id' => $this->produit->id, 'quantite' => 1, 'prix_unitaire' => 465000]]),
            'methode_paiement' => 'Especes',
        ]);

        $this->assertSame($this->vendeur->id_staff, MouvementStock::sole()->id_ut);
    }

    public function test_l_historique_affiche_le_sens_du_mouvement_et_son_auteur(): void
    {
        $this->vendeur->update(['nom' => 'Junior Mba']);
        MouvementStock::create(['id_p' => $this->produit->id, 'type' => 'entree', 'quantite' => 4, 'motif' => 'Réception fournisseur', 'id_ut' => $this->vendeur->id_staff]);

        $this->actingAs($this->vendeur, 'staff')
            ->get(route('gerante.stock.historique', $this->produit))
            ->assertOk()
            ->assertSee('Entrée')
            ->assertSee('+4')
            ->assertSee('Junior Mba');
    }
}
