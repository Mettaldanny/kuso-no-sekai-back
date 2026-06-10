<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id('company_id');
            $table->string('company_name');
            $table->string('company_social_reason', 100)->nullable();
            $table->string('company_tax_id')->nullable();
            $table->string('company_address', 200);
            $table->string('company_phone', 15)->nullable();
            $table->tinyInteger('company_status')->default(1);
            $table->timestamps();
            $table->unsignedBigInteger('country_id');
            $table->foreign('country_id')->references('country_id')->on('countries');
            $table->unique(['country_id', 'company_tax_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
