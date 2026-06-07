<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        $existing = DB::table('settings')->pluck('key')->toArray();
        $toInsert = [];
        if (!in_array('owner_commission_rate', $existing)) {
            $toInsert[] = ['key' => 'owner_commission_rate', 'label' => 'Komisi Owner (%)', 'value' => '80', 'created_at' => now(), 'updated_at' => now()];
        }
        if (!in_array('platform_commission_rate', $existing)) {
            $toInsert[] = ['key' => 'platform_commission_rate', 'label' => 'Komisi Platform (%)', 'value' => '20', 'created_at' => now(), 'updated_at' => now()];
        }
        if (!empty($toInsert)) {
            DB::table('settings')->insert($toInsert);
        }
    }
    public function down(): void {
        DB::table('settings')->whereIn('key', ['owner_commission_rate', 'platform_commission_rate'])->delete();
    }
};
