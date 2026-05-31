<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employe_salaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employees')->onDelete('cascade');
            $table->decimal('ancien_salaire', 10, 2);
            $table->decimal('nouveau_salaire', 10, 2);
            $table->string('raison')->nullable();
            $table->date('date_changement');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe_salaires');
    }
};
