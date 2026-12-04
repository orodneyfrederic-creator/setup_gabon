<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NettoyageBaseDeDonneesTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_tables_des_fonctions_abandonnees_n_existent_plus(): void
    {
        foreach (['adresses', 'paiements', 'notifications', 'conversations', 'messages', 'chat_messages', 'vente_caisses', 'ligne_vente_caisses'] as $table) {
            $this->assertFalse(Schema::hasTable($table), "La table {$table} devrait avoir été supprimée.");
        }

        $this->assertTrue(Schema::hasTable('commandes'));
        $this->assertTrue(Schema::hasTable('vente_pos'));
    }
}
