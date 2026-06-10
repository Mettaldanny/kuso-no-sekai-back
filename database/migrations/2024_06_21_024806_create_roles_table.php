<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('role_id');
            $table->string('role_name',20);
            $table->string('role_description',255)->nullable();
            $table->boolean('is_system')->default(true);
            $table->tinyInteger('role_status')->default(1);
            $table->unsignedBigInteger('company_id')->nullable();
            $table->timestamps();
            $table->foreign('company_id')->references('company_id')->on('companies');
            $table->unique(['company_id', 'role_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
