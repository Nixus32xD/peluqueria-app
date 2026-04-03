<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('business_name');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('address_line');
            $table->string('city');
            $table->string('state');
            $table->string('whatsapp_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('map_url')->nullable();
            $table->string('booking_cta_text')->default('Asignar turno');
            $table->string('landing_hero_title');
            $table->text('landing_hero_subtitle')->nullable();
            $table->string('landing_about_title')->nullable();
            $table->text('landing_about_body')->nullable();
            $table->unsignedInteger('slot_interval_minutes')->default(30);
            $table->unsignedInteger('booking_horizon_days')->default(45);
            $table->unsignedInteger('min_notice_minutes')->default(60);
            $table->unsignedInteger('cancellation_notice_minutes')->default(180);
            $table->boolean('auto_confirm_specific_barber')->default(true);
            $table->string('timezone')->default('America/Argentina/Mendoza');
            $table->timestamps();
        });

        Schema::create('business_hours', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_setting_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('opens_at');
            $table->time('closes_at');
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['business_setting_id', 'day_of_week']);
        });

        Schema::create('business_day_exceptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('business_setting_id')->constrained()->cascadeOnDelete();
            $table->date('exception_date');
            $table->boolean('is_closed')->default(true);
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->index(['business_setting_id', 'exception_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_day_exceptions');
        Schema::dropIfExists('business_hours');
        Schema::dropIfExists('business_settings');
    }
};
