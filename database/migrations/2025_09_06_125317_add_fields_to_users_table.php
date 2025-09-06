<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajouter school_id après la colonne email
            $table->unsignedBigInteger('school_id')->nullable()->after('email');

            // Ajouter is_active après password
            $table->boolean('is_active')->default(true)->after('password');

            // Ajouter last_login après is_active
            $table->timestamp('last_login')->nullable()->after('is_active');

            // Créer la contrainte de clé étrangère vers la table schools
            $table->foreign('school_id')->references('id')->on('schools')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère d'abord
            $table->dropForeign(['school_id']);

            // Puis supprimer les colonnes ajoutées
            $table->dropColumn(['school_id', 'is_active', 'last_login']);
        });
    }
}