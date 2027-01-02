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
    Schema::table('products', function (Blueprint $table) {
        $table->text('description')->nullable()->after('name');
        $table->integer('sale_price')->nullable()->after('price');
        $table->string('sku', 50)->nullable()->unique()->after('sale_price');
        $table->string('status', 10)->default('active')->after('sku');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['description', 'sale_price', 'sku', 'status']);
    });
}
};
