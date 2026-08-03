<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->timestamp('returned_at')->nullable()->after('end_date');
            $table->enum('return_condition', ['good', 'damaged', 'lost'])->nullable()->after('returned_at');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['returned_at', 'return_condition']);
        });
    }
};