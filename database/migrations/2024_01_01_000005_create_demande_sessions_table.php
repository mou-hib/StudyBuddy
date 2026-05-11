<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutore_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('tuteur_id')->constrained('profil_tuteurs')->cascadeOnDelete();
            $table->string('matiere', 100);
            $table->text('objectifs');
            $table->string('creneaux_preferes', 255)->nullable();
            $table->enum('statut', ['en_attente', 'acceptée', 'refusée'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_sessions');
    }
};
