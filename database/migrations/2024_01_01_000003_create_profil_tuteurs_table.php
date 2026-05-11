<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_tuteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')->unique()->constrained('utilisateurs')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->enum('statut', ['en_attente', 'validé', 'refusé'])->default('en_attente');
            $table->float('note_moyenne')->default(0);
            $table->integer('nb_sessions')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_tuteurs');
    }
};
