<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('real_estates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('deal_id')->nullable()->constrained()->nullOnDelete();
            $table->double('buildOfRealEstate')->unique();
            $table->string('title');
            $table->string('description');
            $table->enum('type', ['sale', 'rent']);
            $table->string('latitude');
            $table->string('longitude');
            $table->string('city');
            $table->string('region');
            $table->string('neighborhood');
            $table->string('street');
            $table->integer('buildingNumber');
            $table->integer('numberOfInquiries')->default(0);
            $table->double('price')->default(0);
            $table->double('commission')->default(0);
            $table->boolean('commissionPaid')->default(false);
            $table->double('totalPrice')->default(0);
            $table->double('area')->default(0);
            $table->enum('status', ['sold', 'reserved', 'available'])->default('available');
            $table->integer('views')->default(0);
            $table->integer('siteRequest')->default(0);
            $table->json('features');
            $table->enum('rentType', ['day', 'month', 'year'])->nullable();
            $table->double('rentPrice')->nullable();
            $table->integer('rentDuration')->nullable();
            $table->string('electronicPdf');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('real_estates');
    }
};
