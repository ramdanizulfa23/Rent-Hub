<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wishlists')) {
            $wishlists = DB::table('wishlists')->get();
            foreach ($wishlists as $w) {
                // insert into carts if not already present
                DB::table('carts')->insertOrIgnore([
                    'user_id' => $w->user_id,
                    'item_id' => $w->item_id,
                    'days' => 1,
                    'created_at' => $w->created_at ?? now(),
                    'updated_at' => $w->updated_at ?? now(),
                ]);
            }

            Schema::dropIfExists('wishlists');
        }
    }

    public function down(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'item_id']);
        });

        // move back from carts to wishlists (best-effort)
        if (Schema::hasTable('carts')) {
            $carts = DB::table('carts')->get();
            foreach ($carts as $c) {
                DB::table('wishlists')->insertOrIgnore([
                    'user_id' => $c->user_id,
                    'item_id' => $c->item_id,
                    'created_at' => $c->created_at ?? now(),
                    'updated_at' => $c->updated_at ?? now(),
                ]);
            }
        }
    }
};