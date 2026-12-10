<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasEnabledSetting = Schema::hasColumn('general_settings', 'wallet_topup_enabled');
        $hasUrlSetting = Schema::hasColumn('general_settings', 'wallet_topup_url');

        Schema::table('general_settings', function (Blueprint $table) use ($hasEnabledSetting, $hasUrlSetting) {
            if (!$hasEnabledSetting) {
                $table->boolean('wallet_topup_enabled')->default(true);
            }

            if (!$hasUrlSetting) {
                $table->string('wallet_topup_url', 2048)
                    ->nullable()
                    ->default('https://app.fawaterk.com/ec/altayarvip-e-payment');
            }
        });
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('general_settings', 'wallet_topup_enabled')) {
            $columns[] = 'wallet_topup_enabled';
        }

        if (Schema::hasColumn('general_settings', 'wallet_topup_url')) {
            $columns[] = 'wallet_topup_url';
        }

        if ($columns) {
            Schema::table('general_settings', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
