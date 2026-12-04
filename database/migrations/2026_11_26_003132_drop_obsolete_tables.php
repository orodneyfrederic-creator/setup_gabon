<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supprime les tables d'anciennes fonctions abandonnées, que plus aucun code n'utilise :
 * messagerie (conversations, messages, chat_messages), ancienne caisse (remplacée par vente_pos),
 * adresses (remplacées par l'adresse de livraison de la commande), notifications maison
 * et paiements (vérification des paiements mobiles retirée).
 *
 * Par sécurité, la migration s'arrête si l'une de ces tables contient encore des données :
 * elles doivent être examinées avant toute suppression.
 */
return new class extends Migration
{
    /**
     * Ordre de suppression : les tables qui en référencent d'autres d'abord.
     *
     * @var list<string>
     */
    private const TABLES_OBSOLETES = [
        'chat_messages',
        'messages',
        'conversations',
        'ligne_vente_caisses',
        'vente_caisses',
        'adresses',
        'notifications',
        'paiements',
    ];

    public function up(): void
    {
        $tablesNonVides = array_filter(
            self::TABLES_OBSOLETES,
            fn (string $table): bool => Schema::hasTable($table) && DB::table($table)->exists()
        );

        if ($tablesNonVides !== []) {
            throw new RuntimeException('Tables obsolètes contenant encore des données, à examiner avant suppression : '.implode(', ', $tablesNonVides).'.');
        }

        Schema::disableForeignKeyConstraints();

        foreach (self::TABLES_OBSOLETES as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Les fonctions correspondantes n'existent plus : il n'y a rien à recréer.
     */
    public function down(): void {}
};
