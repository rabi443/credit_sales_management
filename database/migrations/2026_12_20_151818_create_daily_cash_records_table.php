<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_cash_records', function (Blueprint $table) {
            $table->id();

            // Only one record per date.
            $table->date('record_date')->unique();

            // Signed decimal values: positive and negative are allowed.
            $table->decimal('opening_balance', 12, 2)->default(0);
            $table->decimal('closing_balance', 12, 2)->default(0);
            $table->decimal('saving', 12, 2)->default(0);
            $table->decimal('purchase_use', 12, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_cash_records');
    }
};
