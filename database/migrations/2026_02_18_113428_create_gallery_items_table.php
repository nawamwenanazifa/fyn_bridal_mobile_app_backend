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
       Schema::create('gallery_items', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('image_url');          // stored path or full URL
        $table->string('category');           // Bride, Bridesmaid, Girls
        $table->json('tags')->nullable();     // ["elegant","veil"]
        $table->string('photographer_name');
        $table->string('price');              // e.g. "$350/hr"
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
