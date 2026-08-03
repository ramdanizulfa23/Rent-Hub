<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payouts', function (Blueprint $table) {
            $table->foreignId('rental_id')->nullable()->constrained()->nullOnDelete()->after('seller_id');
            $table->decimal('vendor_amount', 12, 2)->default(0)->after('admin_fee');
        });
    }

    public function down(): void
    {
        Schema::table('payouts', function (Blueprint $table) {
            $table->dropColumn(['rental_id', 'vendor_amount']);
        });
    }
};