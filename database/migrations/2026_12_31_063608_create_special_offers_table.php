<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `image` is the full offer poster (usually a tall 9:16 story graphic). The Special
     * Offers page crops it into a landscape card and shows it whole in the lightbox.
     * display_from/display_until work the same as on events: null means no limit.
     */
    public function up(): void
    {
        Schema::create('special_offers', function (Blueprint $table) {
            $table->id();
            $table->string('label')->nullable();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('image');
            $table->date('display_from')->nullable();
            $table->date('display_until')->nullable();
            $table->boolean('show_in_popup')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('special_offers');
    }
};
