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
    Schema::table('categories', function (Blueprint $table) {
        $table->dropUnique(['name']);
        $table->foreignId('parent_id')->nullable()->after('id')
              ->constrained('categories')->nullOnDelete();
    });

    Schema::table('category_attributes', function (Blueprint $table) {
        $table->boolean('is_variant')->default(false)->after('is_required');
    });
}

public function down(): void
{
    Schema::table('category_attributes', function (Blueprint $table) {
        $table->dropColumn('is_variant');
    });

    Schema::table('categories', function (Blueprint $table) {
        $table->dropConstrainedForeignId('parent_id');
        $table->unique('name');
    });
}
};
