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
        Schema::create('donars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('blood_group');
            $table->string('gender');
            $table->date('date_of_birth');
            $table->string('address');
            $table->string('city');
            $table->date('last_donation_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('donate_count')->nullable();
            $table->string('profile_image')->nullable();
            $table->timestamps();

            $table->index(['email']);
            $table->index('status');
            $table->index('blood_group');
            $table->index('city');
            $table->index('phone');
            $table->index('donate_count');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donars');
    }
};
