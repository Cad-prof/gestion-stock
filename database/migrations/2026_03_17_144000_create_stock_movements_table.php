<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Historique complet de tous les mouvements de stock.
     * Chaque entrée (réapprovisionnement) ou sortie (vente, perte) est tracée.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            // Produit concerné
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            // Utilisateur qui a effectué le mouvement
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            // Type de mouvement
            $table->enum('type', ['in', 'out', 'adjustment'])
            ->default('in');

            $table->integer('quantity');
            $table->integer('stock_before');
            $table->integer('stock_after');

            // Détails
            $table->string('reason', 255)->nullable();
            $table->string('reference', 100)->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            // Index pour les recherches/filtres courants
            $table->index(['product_id', 'type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
