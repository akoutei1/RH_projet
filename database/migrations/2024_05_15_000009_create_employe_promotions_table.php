<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employe_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employees')->onDelete('cascade');
            $table->string('ancien_poste');
            $table->string('nouveau_poste');
            $table->string('ancien_niveau');
            $table->string('nouveau_niveau');
            $table->decimal('ancien_salaire', 10, 2)->nullable();
            $table->decimal('nouveau_salaire', 10, 2)->nullable();
            $table->date('date_promotion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe_promotions');
    }
};
