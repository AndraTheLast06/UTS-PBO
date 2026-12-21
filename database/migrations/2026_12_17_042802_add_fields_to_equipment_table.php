<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('code')->unique();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->enum('condition', [
                'baik',
                'perlu servis',
                'rusak'
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['code']);
            $table->dropColumn([
                'category_id',
                'code',
                'name',
                'brand',
                'condition'
            ]);
        });
    }
};
