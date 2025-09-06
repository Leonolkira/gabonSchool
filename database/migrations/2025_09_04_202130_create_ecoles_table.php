<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ecoles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // code unique 4-5 chiffres
            $table->string('nom_ecole')->unique();
            $table->string('nom_principal');
            $table->string('email_ecole')->unique();
            $table->string('telephone', 20);
            $table->string('adresse');
            $table->string('code_postal', 10);
            $table->string('ville', 100);
            $table->enum('type_ecole', ['publique', 'privee', 'internationale', 'mixte']);
            $table->enum('status', ['active', 'inactive', 'en_attente', 'suspendue'])->default('active');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Index pour améliorer les performances
            $table->index('status');
            $table->index('nom_ecole');
            $table->index('ville');
            $table->index('type_ecole');
            $table->index('code_postal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ecoles');
    }
};