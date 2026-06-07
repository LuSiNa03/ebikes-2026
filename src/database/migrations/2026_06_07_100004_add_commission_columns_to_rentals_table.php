<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::table('rentals', function (Blueprint $table) {
            $table->decimal('owner_share', 12, 2)->default(0)->after('platform_fee');
            $table->decimal('platform_share', 12, 2)->default(0)->after('owner_share');
        });
    }
    public function down(): void {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['owner_share', 'platform_share']);
        });
    }
};
