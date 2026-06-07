<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ===== USERS: user_code, owner_code, latitude, longitude =====
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_code')->nullable()->unique()->after('id');
            $table->string('owner_code')->nullable()->unique()->after('user_code');
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        // ===== BIKES: price_per_30_minutes, penalty_per_minute =====
        Schema::table('bikes', function (Blueprint $table) {
            $table->decimal('price_per_30_minutes', 10, 2)->default(5000)->after('description');
            $table->decimal('penalty_per_minute', 10, 2)->default(0)->after('price_per_30_minutes');
        });

        // ===== RENTALS: selfie, geolocation, platform_fee, late_fee =====
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('selfie_photo')->nullable()->after('return_proof_image');
            $table->decimal('loc_latitude', 10, 7)->nullable()->after('selfie_photo');
            $table->decimal('loc_longitude', 10, 7)->nullable()->after('loc_latitude');
            $table->decimal('platform_fee', 10, 2)->default(0)->after('penalty_price');
            $table->decimal('late_fee', 10, 2)->default(0)->after('platform_fee');
        });

        // ===== REVIEWS: Drop old & recreate as polymorphic two-way =====
        Schema::dropIfExists('reviews');
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // pemberi review
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');
            $table->string('reviewable_type'); // 'bike', 'owner', 'user'
            $table->unsignedBigInteger('reviewable_id');
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['reviewable_type', 'reviewable_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['user_code', 'owner_code', 'latitude', 'longitude']);
        });

        Schema::table('bikes', function (Blueprint $table) {
            $table->dropColumn(['price_per_30_minutes', 'penalty_per_minute']);
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['selfie_photo', 'loc_latitude', 'loc_longitude', 'platform_fee', 'late_fee']);
        });

        Schema::dropIfExists('reviews');
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('bike_id')->constrained()->onDelete('cascade');
            $table->foreignId('rental_id')->nullable()->constrained()->onDelete('set null');
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }
};
