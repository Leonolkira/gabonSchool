<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('numero_etudiant')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('full_name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->enum('gender', ['Masculin', 'Féminin', 'Autre']);
            $table->date('birth_date')->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('ecole_id')->constrained('ecoles')->cascadeOnDelete(); // Référence vers ecoles
            $table->foreignId('class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->string('father_name')->nullable();
            $table->string('father_phone')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_phone')->nullable();
            $table->text('address')->nullable(); // Changé en text pour plus d'espace
            $table->boolean('is_active')->default(true); // Ajouté le champ is_active
            $table->timestamps();
            $table->softDeletes(); // Ajouté soft delete

            // Index pour améliorer les performances
            $table->index('numero_etudiant');
            $table->index('ecole_id');
            $table->index('class_id');
            $table->index('is_active');
            $table->index(['first_name', 'last_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};