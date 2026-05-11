<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tuteur_matieres', function (Blueprint $table) {
            $table->unsignedBigInteger('tuteur_id');
            $table->unsignedBigInteger('matiere_id');
            $table->primary(['tuteur_id', 'matiere_id']);
            $table->foreign('tuteur_id')->references('id')->on('profil_tuteurs')->cascadeOnDelete();
            $table->foreign('matiere_id')->references('id')->on('matieres')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tuteur_matieres');
    }
};
