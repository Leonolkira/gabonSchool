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
        Schema::table('students', function (Blueprint $table) {
            // Renommer la colonne school_id en ecole_id
            $table->renameColumn('school_id', 'ecole_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Revenir à l'ancien nom en cas de rollback
            $table->renameColumn('ecole_id', 'school_id');
        });
    }
};