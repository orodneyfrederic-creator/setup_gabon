<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * - mouvement_stocks.id_ut désigne désormais toujours le membre du personnel qui a fait le mouvement :
 *   il devient une clé étrangère vers staff. Les valeurs qui ne correspondent à aucun membre
 *   (anciens mouvements rattachés à un client) sont remises à null.
 * - devis.id_ut est retiré : un devis est créé par le personnel, la colonne restait toujours vide.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('mouvement_stocks')
            ->whereNotNull('id_ut')
            ->whereNotIn('id_ut', DB::table('staff')->select('id_staff'))
            ->update(['id_ut' => null]);

        Schema::table('mouvement_stocks', function (Blueprint $table) {
            $table->foreign('id_ut')->references('id_staff')->on('staff')->nullOnDelete();
        });

        Schema::table('devis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_ut');
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->foreignId('id_ut')->nullable()->after('date_validite')->constrained('users')->nullOnDelete();
        });

        Schema::table('mouvement_stocks', function (Blueprint $table) {
            $table->dropForeign(['id_ut']);
        });
    }
};
