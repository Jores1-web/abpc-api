<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sinistres', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('citoyen_id')->nullable()->constrained('citoyens')->nullOnDelete();
            $table->foreignId('type_sinistre_id')->constrained('types_sinistres');
            $table->string('nom_citoyen', 100)->nullable();
            $table->string('prenom_citoyen', 100)->nullable();
            $table->string('contact_citoyen', 30)->nullable();
            $table->text('description');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('adresse', 255)->nullable();
            $table->enum('gravite', ['jaune', 'orange', 'rouge']);
            $table->enum('statut', ['nouveau', 'en_cours', 'cloture'])->default('nouveau');
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();
            $table->index('statut');
            $table->index('gravite');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinistres');
    }
};