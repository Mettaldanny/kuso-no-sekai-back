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
        Schema::create('permissions', function (Blueprint $table)
        {
            $table->id('permission_id');
            $table->string('permission_name', 100);
            $table->string('permission_slug', 150)->unique();
            $table->tinyInteger('permission_status')->default(1);
            $table->text('permission_description')->nullable();
            $table->unsignedBigInteger('module_id');
            $table->timestamps();
            $table->foreign('module_id')->references('module_id')->on('modules');
            $table->index(['module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
