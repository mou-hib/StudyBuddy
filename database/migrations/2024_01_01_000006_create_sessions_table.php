<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->unique()->constrained('demande_sessions')->cascadeOnDelete();
            $table->dateTime('creneau');
            $table->string('lieu_ou_lien', 255)->nullable();
            $table->enum('statut', ['planifiée', 'effectuée', 'annulée'])->default('planifiée');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
