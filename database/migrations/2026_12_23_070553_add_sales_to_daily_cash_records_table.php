<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_cash_records', function (Blueprint $table) {
            $table->decimal('sales', 12, 2)->default(0)->after('closing_balance');
        });
    }

    public function down(): void
    {
        Schema::table('daily_cash_records', function (Blueprint $table) {
            $table->dropColumn('sales');
        });
    }
};
