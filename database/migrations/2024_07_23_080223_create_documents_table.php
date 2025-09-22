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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('requisitioner');
            $table->string('title');
            $table->string('content');
            $table->string('type');
            $table->string('remarks');
            $table->string('file_path')->nullable(); // Stores the file path
            $table->enum('file_type', ['pdf', 'image'])->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('documents');

    Schema::table('documents', function (Blueprint $table) {
        $table->dropColumn(['file_path', 'file_type']);
    });

    }
};
