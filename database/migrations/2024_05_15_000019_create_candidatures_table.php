<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidat_id')->constrained('candidats')->onDelete('cascade');
            $table->foreignId('offre_emploi_id')->constrained('offres_emploi')->onDelete('cascade');
            $table->string('cv_path')->nullable();
            $table->string('lettre_motivation_path')->nullable();
            $table->integer('score_cv')->nullable();
            $table->string('statut_traitement')->default('nouveau');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
