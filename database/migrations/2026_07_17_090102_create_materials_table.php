<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {

            $table->id();

            // Category
            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            // Material Name
            $table->string('material_name');

            // Opening Balance
            $table->decimal('opening_balance',12,2);

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};