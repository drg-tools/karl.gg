<?php

use Database\Seeders\PerkSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. Perks are shared by every class, so they have no character.
     * The curated catalog is loaded here so each environment has perks as soon as it migrates.
     */
    public function up(): void
    {
        Schema::create('perks', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('type', 16);
            $table->text('description');
            $table->string('icon');
            $table->timestamps();
        });

        (new PerkSeeder)->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perks');
    }
};
