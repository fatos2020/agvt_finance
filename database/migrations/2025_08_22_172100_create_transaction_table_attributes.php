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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('type');
            $table->string('description')->nullable();
            $table->decimal('amount', 12, 2);
            $table->unsignedBigInteger('user_id');

            //colonnes polymorphiques
            $table->nullableMorphs('source'); //crée 'source_id' et 'source_type'
            $table->nullableMorphs('destination'); //crée 'destination_id' et 'destination_type'

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            //
        });
    }
};
