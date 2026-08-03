<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_transaction_id')->nullable()->after('transaction_id');
            $table->string('midtrans_order_id')->nullable()->after('midtrans_transaction_id');
            $table->json('midtrans_response')->nullable()->after('midtrans_order_id');
            $table->timestamp('paid_at')->nullable()->after('midtrans_response');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['midtrans_transaction_id', 'midtrans_order_id', 'midtrans_response', 'paid_at']);
        });
    }
};