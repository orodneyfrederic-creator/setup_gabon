<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Marque;
use App\Models\Produit;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuppressionCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private Staff $gerante;

    private Category $categorie;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);
        $this->categorie = Category::create(['nom' => 'Ordinateurs portables']);
    }

    private function produit(): Produit
    {
        return Produit::create([
            'designation' => 'HP Probook 440 G8',
            'prix_unitaire' => 465000,
            'quantite' => 5,
            'reference' => 'LAP-HP-001',
            'id_cat' => $this->categorie->id,
            'id_m' => Marque::create(['nom' => 'HP'])->id,
        ]);
    }

    public function test_un_produit_deja_commande_ne_peut_pas_etre_supprime(): void
    {
        $produit = $this->produit();
        $commande = Commande::create(['client_nom' => 'Mireille Ndong', 'date_c' => now(), 'statut' => 'livree', 'montant_c' => 465000]);
        LigneCommande::create(['id_c' => $commande->id, 'id_p' => $produit->id, 'quantite_com' => 1, 'prix_unitaire_com' => 465000]);

        $this->actingAs($this->gerante, 'staff')
            ->delete(route('gerante.produits.destroy', $produit))
            ->assertSessionHas('error');

        $this->assertModelExists($produit);
        $this->assertSame(1, LigneCommande::count());
    }

    public function test_un_produit_jamais_commande_peut_etre_supprime(): void
    {
        $produit = $this->produit();

        $this->actingAs($this->gerante, 'staff')
            ->delete(route('gerante.produits.destroy', $produit))
            ->assertSessionHas('success');

        $this->assertModelMissing($produit);
    }

    public function test_une_categorie_qui_contient_des_produits_ne_peut_pas_etre_supprimee(): void
    {
        $this->produit();

        $this->actingAs($this->gerante, 'staff')
            ->delete(route('gerante.categories.destroy', $this->categorie))
            ->assertSessionHas('error');

        $this->assertModelExists($this->categorie);
    }

    public function test_une_categorie_vide_peut_etre_supprimee(): void
    {
        $this->actingAs($this->gerante, 'staff')
            ->delete(route('gerante.categories.destroy', $this->categorie))
            ->assertSessionHas('success');

        $this->assertModelMissing($this->categorie);
    }
}
