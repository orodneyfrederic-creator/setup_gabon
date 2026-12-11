<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Marque;
use App\Models\Produit;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoutonWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_bouton_whatsapp_flottant_apparait_sur_la_boutique(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('bouton-whatsapp', false)
            ->assertSee('https://wa.me/'.config('boutique.whatsapp').'?text='.rawurlencode("Bonjour SETUP-Gabon, j'ai une question."), false);
    }

    public function test_sur_une_fiche_produit_le_message_cite_le_produit(): void
    {
        $produit = Produit::create([
            'designation' => 'HP Probook 440 G8',
            'prix_unitaire' => 465000,
            'quantite' => 5,
            'reference' => 'LAP-HP-001',
            'id_cat' => Category::create(['nom' => 'Ordinateurs portables'])->id,
            'id_m' => Marque::create(['nom' => 'HP'])->id,
        ]);

        $this->get(route('produits.show', $produit->id))
            ->assertOk()
            ->assertSee(rawurlencode("Bonjour SETUP-Gabon, j'ai une question sur : HP Probook 440 G8"), false);
    }

    public function test_le_bouton_n_apparait_pas_dans_l_espace_gerante(): void
    {
        $gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);

        $this->actingAs($gerante, 'staff')->get(route('gerante.dashboard'))
            ->assertOk()
            ->assertDontSee('bouton-whatsapp', false);
    }
}
