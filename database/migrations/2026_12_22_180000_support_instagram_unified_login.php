<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('instagram_accounts', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->change();
        });
        if (!Schema::hasColumn('instagram_accounts', 'login_mode')) {
            Schema::table('instagram_accounts', function (Blueprint $table) {
                $table->string('login_mode', 20)->default('instagram');
            });
        }
    }

    public function down(): void
    {
        if (\Illuminate\Support\Facades\DB::table('instagram_accounts')->where('login_mode', 'unified')->exists()) {
            throw new \RuntimeException('Disconnect Unified Login accounts before rolling back.');
        }
        Schema::table('instagram_accounts', function (Blueprint $table) {
            $table->dropColumn('login_mode');
            $table->timestamp('expires_at')->nullable(false)->change();
        });
    }
};
