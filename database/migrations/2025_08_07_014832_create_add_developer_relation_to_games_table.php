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
        Schema::table('games', function (Blueprint $table) {
            // Verwijder de oude string kolom
            $table->dropColumn('developer');

            // Voeg de foreign key toe naar bestaande developers tabel
            $table->foreignId('developer_id')
                ->nullable()
                ->constrained('developers')
                ->nullOnDelete(); // als developer verwijderd wordt, wordt developer_id null
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropForeign(['developer_id']);
            $table->dropColumn('developer_id');

            $table->string('developer'); // zet originele kolom terug bij rollback
        });
    }
};
