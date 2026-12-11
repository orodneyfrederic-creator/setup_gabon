<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\LigneVentePos;
use App\Models\Marque;
use App\Models\Produit;
use App\Models\Staff;
use App\Models\VentePos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CaissePrixRemiseTest extends TestCase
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
            'prix_achat' => 400000,
            'quantite' => 5,
            'reference' => 'LAP-HP-001',
            'id_cat' => Category::create(['nom' => 'Ordinateurs portables', 'remise_max_pct' => 2])->id,
            'id_m' => Marque::create(['nom' => 'HP'])->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $ligne
     */
    private function encaisser(array $ligne): TestResponse
    {
        return $this->actingAs($this->vendeur, 'staff')->post(route('gerante.pos.store'), [
            'panier' => json_encode([array_merge(['id' => $this->produit->id, 'quantite' => 1], $ligne)]),
            'methode_paiement' => 'Especes',
        ]);
    }

    public function test_le_prix_envoye_par_le_navigateur_est_ignore_au_profit_du_catalogue(): void
    {
        $this->encaisser(['prix_unitaire' => 1000])->assertSessionHasNoErrors();

        $this->assertEquals(465000, VentePos::sole()->montant_total);
        $ligne = LigneVentePos::sole();
        $this->assertEquals(465000, $ligne->prix_unitaire);
        $this->assertEquals(465000, $ligne->prix_catalogue_unitaire);
        $this->assertNull($ligne->motif_remise);
    }

    public function test_une_remise_dans_la_limite_est_acceptee_et_tracee_avec_son_motif(): void
    {
        // 2 % de remise maximale sur 465 000 F : prix minimum 455 700 F
        $this->encaisser(['prix_remise' => 455700, 'motif_remise' => 'Client fidèle'])->assertSessionHasNoErrors();

        $ligne = LigneVentePos::sole();
        $this->assertEquals(455700, $ligne->prix_final_unitaire);
        $this->assertEquals(465000, $ligne->prix_catalogue_unitaire);
        $this->assertSame('Client fidèle', $ligne->motif_remise);
        $this->assertEquals(455700, VentePos::sole()->montant_total);
    }

    public function test_une_remise_trop_forte_est_refusee_sans_toucher_au_stock(): void
    {
        $this->encaisser(['prix_remise' => 455699, 'motif_remise' => 'Client fidèle'])
            ->assertSessionHasErrors(['panier' => 'Remise trop forte pour HP Probook 440 G8 : le prix ne peut pas descendre sous 455 700 FCFA.']);

        $this->assertSame(0, VentePos::count());
        $this->assertSame(5, $this->produit->fresh()->quantite);
    }

    public function test_une_remise_sans_motif_est_refusee(): void
    {
        $this->encaisser(['prix_remise' => 460000, 'motif_remise' => '  '])->assertSessionHasErrors('panier');

        $this->assertSame(0, VentePos::count());
    }

    public function test_la_remise_ne_descend_jamais_sous_le_prix_d_achat(): void
    {
        $this->produit->update(['prix_achat' => 462000]);

        $this->encaisser(['prix_remise' => 460000, 'motif_remise' => 'Client fidèle'])
            ->assertSessionHasErrors(['panier' => 'Remise trop forte pour HP Probook 440 G8 : le prix ne peut pas descendre sous 462 000 FCFA.']);
    }

    public function test_la_caisse_affiche_le_prix_minimum_de_chaque_produit(): void
    {
        $this->actingAs($this->vendeur, 'staff')->get(route('gerante.pos.index'))
            ->assertOk()
            ->assertSee('465000, 5, 455700)', false);
    }
}
