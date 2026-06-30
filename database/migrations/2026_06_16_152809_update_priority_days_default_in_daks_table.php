<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('daks', function (Blueprint $table) {
            $table->integer('priority_days')->default(15)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('daks', function (Blueprint $table) {
            $table->integer('priority_days')->nullable()->default(null)->change();
        });
    }
};