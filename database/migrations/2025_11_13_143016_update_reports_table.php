<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Додаємо name тільки якщо його ще немає
            if (!Schema::hasColumn('reports', 'name')) {
                $table->string('name')->after('id')->nullable();
            }

            // Додаємо file_path тільки якщо його ще немає
            if (!Schema::hasColumn('reports', 'file_path')) {
                $table->string('file_path')->after('payload')->nullable();
            }

            // Робимо path nullable
            if (Schema::hasColumn('reports', 'path')) {
                $table->string('path')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // При відкаті просто залишаємо все як є
            // або визначаємо конкретні дії за потребою
        });
    }
};
