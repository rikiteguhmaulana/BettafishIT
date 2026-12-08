<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('slot_number');
            $table->enum('status', ['available', 'booked', 'sold'])->default('available');
            $table->foreignId('purchased_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['product_id', 'slot_number']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_variants');
    }
};
