<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('user_name', 100);
            $table->string('user_surname', 100);
            $table->string('user_email', 150)->unique();
            $table->timestamp('user_email_verified_at')->nullable();
            $table->string('user_password');
            $table->rememberToken();
            $table->unsignedBigInteger('active_company_id')->nullable();
            $table->tinyInteger('user_status')->default(1);
            $table->dateTime('user_last_login_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
