<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_gateway')->nullable()->after('status');
            $table->string('gateway_reference')->nullable()->after('payment_gateway');
            $table->text('gateway_checkout_url')->nullable()->after('gateway_reference');
            $table->json('gateway_payload')->nullable()->after('gateway_checkout_url');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_gateway',
                'gateway_reference',
                'gateway_checkout_url',
                'gateway_payload',
            ]);
        });
    }
};
