<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_settings', function (Blueprint $table) {
            $table->id();
            $table->string('kpi_name')->unique();
            $table->integer('target')->default(2);
            $table->decimal('weight', 5, 2)->default(50.00);
            $table->decimal('penalty_rate', 5, 2)->default(-7.00);
            $table->timestamps();
        });

        Schema::create('table_kpi_marketing', function (Blueprint $table) {
            $table->id();
            $table->string('tasklist', 100)->nullable();
            $table->string('kpi', 100)->nullable();
            $table->string('karyawan', 100)->nullable();
            $table->date('deadline')->nullable();
            $table->date('aktual')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_kpi_marketing');
        Schema::dropIfExists('kpi_settings');
    }
};
