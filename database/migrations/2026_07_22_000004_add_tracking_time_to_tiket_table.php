<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->timestamp('checkin_at')->nullable()->after('status_checkin');
            $table->timestamp('checkout_at')->nullable()->after('status_checkout');
        });
    }

    public function down(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->dropColumn(['checkin_at', 'checkout_at']);
        });
    }
};
