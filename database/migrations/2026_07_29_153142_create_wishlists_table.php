<?php

// Migration create_wishlists_table deprecated: wishlist feature removed and data migrated to carts.
// File retained for history but converted into a no-op to avoid accidental re-creation.

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // no-op
    }

    public function down(): void
    {
        // no-op
    }
};