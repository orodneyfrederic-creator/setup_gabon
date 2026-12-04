<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Devis;
use App\Models\Marque;
use App\Models\Produit;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DevisCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_gerante_can_create_devis_without_mass_assignment_error(): void
    {
        $gerante = Staff::create([
            'email' => 'gerante@gmail.com',
            'passwd' => 'gerante241',
            'role' => 'gerante',
        ]);

        $category = Category::create([
            'nom' => 'Accessoires',
        ]);

        $marque = Marque::create([
            'nom' => 'Logitech',
        ]);

        $produit = Produit::create([
            'id_cat' => $category->id,
            'id_m' => $marque->id,
            'reference' => 'REF-KEY-001',
            'designation' => 'Clavier Gamer RGB',
            'prix_unitaire' => 25000,
            'quantite' => 10,
            'seuil_alerte' => 2,
        ]);

        $response = $this->actingAs($gerante, 'staff')
            ->post(route('gerante.devis.store'), [
                'client_nom' => 'Alain Mba',
                'client_telephone' => '+24166001122',
                'client_email' => 'alain.mba@gmail.com',
                'lignes' => [
                    [
                        'id_p' => $produit->id,
                        'quantite' => 2,
                    ],
                ],
            ]);

        if (session('error')) {
            dump(session('error'));
        }

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('devis', [
            'client_nom' => 'Alain Mba',
            'client_tel' => '+24166001122',
            'montant_total' => 50000,
        ]);

        $devis = Devis::sole();
        $this->actingAs($gerante, 'staff')->get(route('gerante.devis.index'))->assertSee('+24166001122');
        $this->actingAs($gerante, 'staff')->get(route('gerante.devis.show', $devis))->assertSee('+24166001122');
    }

    public function test_gerante_can_open_and_update_a_draft_devis(): void
    {
        [$gerante, $produit] = $this->creerGeranteEtProduit();
        $autreProduit = Produit::create([
            'id_cat' => $produit->id_cat,
            'id_m' => $produit->id_m,
            'reference' => 'REF-MOU-002',
            'designation' => 'Souris sans fil',
            'prix_unitaire' => 10000,
            'quantite' => 5,
            'seuil_alerte' => 1,
        ]);

        $this->actingAs($gerante, 'staff')->post(route('gerante.devis.store'), [
            'client_nom' => 'Alain Mba',
            'client_telephone' => '+24166001122',
            'lignes' => [['id_p' => $produit->id, 'quantite' => 2]],
        ]);
        $devis = Devis::sole();

        $this->actingAs($gerante, 'staff')->get(route('gerante.devis.edit', $devis))
            ->assertOk()
            ->assertSee('+24166001122')
            ->assertSee('Clavier Gamer RGB');

        $this->actingAs($gerante, 'staff')->put(route('gerante.devis.update', $devis), [
            'client_nom' => 'Alain Mba',
            'client_telephone' => '+24177889900',
            'lignes' => [['id_p' => $autreProduit->id, 'quantite' => 3]],
        ])->assertRedirect(route('gerante.devis.show', $devis))->assertSessionHasNoErrors();

        $devis->refresh();
        $this->assertSame('+24177889900', $devis->client_tel);
        $this->assertEquals(30000, $devis->montant_total);
        $this->assertSame([$autreProduit->id], $devis->lignes()->pluck('id_p')->all());
    }

    public function test_sent_devis_cannot_be_edited(): void
    {
        [$gerante, $produit] = $this->creerGeranteEtProduit();
        $devis = Devis::create([
            'numero' => 'DEV-TEST-0001',
            'client_nom' => 'Alain Mba',
            'client_tel' => '+24166001122',
            'statut' => 'envoye',
            'montant_total' => 0,
        ]);

        $this->actingAs($gerante, 'staff')->get(route('gerante.devis.edit', $devis))
            ->assertRedirect(route('gerante.devis.show', $devis));

        $this->actingAs($gerante, 'staff')->put(route('gerante.devis.update', $devis), [
            'client_nom' => 'Autre nom',
            'client_telephone' => '+24100000000',
            'lignes' => [['id_p' => $produit->id, 'quantite' => 1]],
        ])->assertRedirect(route('gerante.devis.show', $devis));

        $this->assertSame('Alain Mba', $devis->refresh()->client_nom);
    }

    /**
     * @return array{0: Staff, 1: Produit}
     */
    private function creerGeranteEtProduit(): array
    {
        $gerante = Staff::create(['email' => 'gerante@gmail.com', 'passwd' => 'gerante241', 'role' => 'gerante']);
        $produit = Produit::create([
            'id_cat' => Category::create(['nom' => 'Accessoires'])->id,
            'id_m' => Marque::create(['nom' => 'Logitech'])->id,
            'reference' => 'REF-KEY-001',
            'designation' => 'Clavier Gamer RGB',
            'prix_unitaire' => 25000,
            'quantite' => 10,
            'seuil_alerte' => 2,
        ]);

        return [$gerante, $produit];
    }
}
