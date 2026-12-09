<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Credit for freely licensed photos (e.g. "Jane Doe / Flickr (CC BY 2.0)")
     * and a link to the original. Empty for photos NPOs upload themselves.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('image_credit')->nullable();
            $table->string('image_source_url', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['image_credit', 'image_source_url']);
        });
    }
};