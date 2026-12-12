<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_receiving_accounts', function (Blueprint $table): void {
            // Set only for a verified merchant VPA (e.g. PhonePe Business); enables mc/tr and app launch at checkout.
            $table->string('merchant_category_code', 4)->nullable()->after('payee_name');
        });
    }

    public function down(): void
    {
        Schema::table('payment_receiving_accounts', function (Blueprint $table): void {
            $table->dropColumn('merchant_category_code');
        });
    }
};
