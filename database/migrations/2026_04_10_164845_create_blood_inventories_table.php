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
        Schema::create('blood_inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donar_id');
            $table->unsignedBigInteger('recipient_id');
            $table->string('blood_group');
            $table->integer('quantity');
            $table->date('required_date');
            $table->date('received_date');
            $table->timestamps();
            $table->foreign('donar_id')->references('id')->on('donars')->onDelete('cascade');
            $table->foreign('recipient_id')->references('id')->on('recipients')->onDelete('cascade');

            $table->index('blood_group');
            $table->index('required_date');
            $table->index('received_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_inventories');
    }
};
