<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_centers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portal_user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('code', 50)->unique();
            $table->string('center_type', 80);
            $table->string('email')->unique();
            $table->string('phone', 12)->nullable();
            $table->text('address');
            $table->string('city', 100);
            $table->string('state', 100)->nullable();
            $table->string('pin_code', 6)->nullable();
            $table->string('status', 20)->default('Active');
            $table->boolean('is_portal_enabled')->default(true);
            $table->string('contact_person_name', 150);
            $table->string('contact_person_phone', 10);
            $table->string('contact_person_email')->nullable();
            $table->string('contact_person_designation', 80);
            $table->text('contact_person_address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_centers');
    }
};
