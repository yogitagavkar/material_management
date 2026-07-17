<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_transactions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('material_id')
                ->constrained()
                ->cascadeOnDelete();

            // Date
            $table->date('transaction_date');

            // Positive = Inward
            // Negative = Outward
            $table->decimal('quantity',12,2);
            $table->string('type')->ENUM('INWARD','OUTWARD');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_transactions');
    }
};