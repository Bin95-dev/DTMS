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
        Schema::create('incoming', function (Blueprint $table) {
            $table->id();
            $table->string('requisitioner');
            $table->string('title');
            $table->string('content');
            $table->string('type');
            $table->string('remarks');
            $table->string('forwarded_by');
            $table->timestamp('forwarded_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incoming');
    }
};
