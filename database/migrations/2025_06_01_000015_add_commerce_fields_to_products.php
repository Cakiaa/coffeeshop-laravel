<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('original_price', 12, 2)->nullable()->after('price'); // harga coret (untuk diskon)
            $table->decimal('rating', 2, 1)->default(0);   // 0.0 - 5.0
            $table->integer('rating_count')->default(0);
            $table->integer('sold')->default(0);           // jumlah terjual
            $table->boolean('is_featured')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['original_price', 'rating', 'rating_count', 'sold', 'is_featured']);
        });
    }
};
