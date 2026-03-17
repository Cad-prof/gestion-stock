<?php
// database/migrations/xxxx_create_categories_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table des catégories de produits.
     * Chaque produit appartient à une catégorie (ex: Électronique, Mobilier...).
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#005FFF');
            $table->timestamps();
        });
    }

    /**
     * Annuler la migration — supprimer la table.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
