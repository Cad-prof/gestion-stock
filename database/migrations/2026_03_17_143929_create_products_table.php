<?php
// database/migrations/xxxx_create_products_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table principale — les produits du stock.
     * Liée aux catégories et fournisseurs via clés étrangères.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('restrict');         // Empêche suppression si des produits existent

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->onDelete('set null');

            // Informations produit
            $table->string('name', 200);
            $table->string('sku', 50)->unique();
            $table->text('description')->nullable();
            $table->string('unit', 30)->default('pièce');

            // Finances
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('selling_price', 12, 2)->default(0);

            // Stock
            $table->integer('stock_quantity')->default(0);
            $table->integer('alert_threshold')->default(5);
            $table->integer('max_stock')->nullable();

            // Statut
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Index pour accélérer les recherches fréquentes
            $table->index('sku');
            $table->index('stock_quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
