<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employe_benefices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employees')->onDelete('cascade');
            $table->string('type_benefice');
            $table->string('nom');
            $table->decimal('taux_employe', 5, 2)->nullable();
            $table->decimal('taux_employeur', 5, 2)->nullable();
            $table->decimal('montant_mensuel', 10, 2)->nullable();
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('statut')->default('actif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe_benefices');
    }
};
