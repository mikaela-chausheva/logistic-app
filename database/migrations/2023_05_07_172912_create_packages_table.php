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
        Schema::create('packages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('status_id')->unsigned();
            $table->string('type_package');
            $table->string('received_in');
            $table->integer('processed_by_employee_id')->unsigned();
            $table->integer('sender_id')->unsigned();
            $table->string('sender_first_name');
            $table->string('sender_last_name');
            $table->string('sender_phone_number');
            $table->integer('receipent_id')->unsigned();
            $table->string('receipent_first_name');
            $table->string('receipent_last_name');
            $table->string('receipent_phone_number');
            $table->string('delivery_address');
            $table->boolean('is_office_delivery_address');
            $table->double('price_package');
            $table->double('price_logistic_service');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
