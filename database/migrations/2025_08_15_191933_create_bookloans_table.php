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
        Schema::create('bookloans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->onDelete('cascade');
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('livre_id')->constrained('books')->onDelete('cascade');
            $table->date('return_date');
            $table->date('official_return_date')->nullable();
            $table->decimal('penality', 8, 2)->default(0);
            $table->decimal('official_penality', 8, 2)->default(0);
            $table->integer('quantity');
            $table->foreignId('bibliotheque_id')->constrained('libraries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookloans');
    }
};
