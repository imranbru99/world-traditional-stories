<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('culture_entries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('happened_on');
            $table->string('place');
            $table->text('summary')->nullable();
            $table->text('practice')->nullable();
            $table->string('source');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('culture_entries');
    }
};
