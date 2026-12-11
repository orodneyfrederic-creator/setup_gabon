<?php

namespace Tests\Feature;

use App\Models\Commande;
use App\Models\Facture;
use App\Models\Staff;
use App\Models\User;
use App\Models\VentePos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChiffreAffairesTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_tableau_de_bord_et_les_statistiques_affichent_le_meme_chiffre_d_affaires(): void
    {
        $client = User::factory()->create();
        VentePos::create(['numero' => 'POS-1', 'montant_total' => 100000, 'methode_paiement' => 'Especes']);
        Commande::create(['id_ut' => $client->id, 'date_c' => now(), 'statut' => 'confirmee', 'montant_c' => 200000]);
        Commande::create(['id_ut' => $client->id, 'date_c' => now(), 'statut' => 'en_attente', 'montant_c' => 999000]);
        Facture::create(['numero' => 'FAC-1', 'client_nom' => 'Entreprise', 'montant_total' => 50000, 'statut' => 'payee']);
        Facture::create(['numero' => 'FAC-2', 'client_nom' => 'Entreprise', 'montant_total' => 888000, 'statut' => 'emise']);

        $gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);

        $this->actingAs($gerante, 'staff')
            ->get(route('gerante.dashboard'))
            ->assertViewHas('chiffreAffaires', 350000);

        $this->actingAs($gerante, 'staff')
            ->get(route('gerante.analytics.index'))
            ->assertViewHas('caTotal', 350000);
    }

    public function test_les_statistiques_transmettent_les_vraies_donnees_aux_graphiques_bklit(): void
    {
        VentePos::create(['numero' => 'POS-1', 'montant_total' => 100000, 'methode_paiement' => 'especes']);
        Facture::create(['numero' => 'FAC-1', 'client_nom' => 'Entreprise', 'montant_total' => 300000, 'statut' => 'payee']);
        $gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);

        $reponse = $this->actingAs($gerante, 'staff')->get(route('gerante.analytics.index', ['period' => 7]));

        $reponse->assertOk()
            ->assertSee('data-graphique="evolution"', false)
            ->assertSee('data-graphique="paiements"', false)
            ->assertSee(now()->format('Y-m-d'))
            ->assertDontSee('apexcharts')
            ->assertViewHas('datesIso', fn (array $dates) => count($dates) === 7 && end($dates) === now()->format('Y-m-d'));

        // Le canal principal est calculé : ici les factures (300 000) dépassent la caisse (100 000)
        $reponse->assertSeeInOrder(['Canal Principal', 'Factures', '75 % du chiffre']);
    }

    public function test_sans_vente_les_statistiques_affichent_un_etat_vide_au_lieu_d_un_graphique(): void
    {
        $gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);

        $this->actingAs($gerante, 'staff')->get(route('gerante.analytics.index'))
            ->assertOk()
            ->assertDontSee('data-graphique="evolution"', false)
            ->assertSee('Aucune vente sur la période.')
            ->assertSee('Aucun encaissement sur la période');
    }
}
