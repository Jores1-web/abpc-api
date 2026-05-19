<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_statuts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sinistre_id')->constrained('sinistres')->cascadeOnDelete();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->enum('ancien_statut', ['nouveau', 'en_cours', 'cloture']);
            $table->enum('nouveau_statut', ['nouveau', 'en_cours', 'cloture']);
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->index('sinistre_id');
            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_statuts');
    }
};