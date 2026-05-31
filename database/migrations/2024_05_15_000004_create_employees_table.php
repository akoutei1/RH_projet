<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->foreignId('departement_id')->constrained('departements')->onDelete('restrict');
            $table->string('matricule')->unique();
            $table->string('cin')->unique();
            $table->string('telephone')->nullable();
            $table->text('adresse')->nullable();
            $table->date('date_naissance');
            $table->enum('sexe', ['M', 'F']);
            $table->string('poste');
            $table->string('niveau');
            $table->decimal('salaire_actuel', 10, 2);
            $table->string('statut')->default('actif');
            $table->date('date_embauche');
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
