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
        Schema::table('payment', function (Blueprint $table) {
            // MariaDB 10.4: json() akan jadi LONGTEXT. Ini OK.
            $table->json('meta')->nullable()->after('transaction_status');
            $table->timestamp('paid_at')->nullable()->after('meta');
            $table->string('signature_key')->nullable()->after('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment', function (Blueprint $table) {
            $table->dropColumn(['meta', 'paid_at', 'signature_key']);
        });
    }
};
