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
        Schema::create('modules', function (Blueprint $table)
        {
            $table->id('module_id');
            $table->string('module_name', 100);
            $table->string('module_slug', 100)->unique();
            $table->string('module_icon', 100)->nullable();
            $table->unsignedSmallInteger('module_order')->default(0);
            $table->tinyInteger('module_status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
