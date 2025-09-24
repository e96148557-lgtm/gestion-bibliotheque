<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->foreignId('book_id')->nullable()->constrained('books')->after('loan_id');
            $table->date('expected_return_date')->nullable()->after('due_date');
            $table->date('actual_return_date')->nullable()->after('expected_return_date');
            $table->string('status')->default('non payée')->after('paid');
        });
    }

    public function down(): void
    {
        Schema::table('penalties', function (Blueprint $table) {
            $table->dropForeign(['book_id']);
            $table->dropColumn(['book_id', 'expected_return_date', 'actual_return_date', 'status']);
        });
    }
};

