<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_docs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('pages')->default(0);
            $table->string('filed_to');
            $table->boolean('readable')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_docs');
    }
};
