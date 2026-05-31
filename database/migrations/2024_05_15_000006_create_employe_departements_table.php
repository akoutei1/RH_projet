<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employe_departements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('departement_id')->constrained('departements')->onDelete('restrict');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('raison')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe_departements');
    }
};
