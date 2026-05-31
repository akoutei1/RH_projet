<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employe_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('manager_id')->constrained('employees')->onDelete('restrict');
            $table->string('periode');
            $table->decimal('score_global', 5, 2);
            $table->decimal('note_communication', 5, 2)->nullable();
            $table->decimal('note_competence', 5, 2)->nullable();
            $table->decimal('note_productivite', 5, 2)->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
