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
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('member_type')->nullable(); // e.g. Gold, Silver
            $table->date('birth_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('nation')->nullable();
            $table->date('join_date')->nullable();

            // Advanced Time Share Details
            $table->enum('membership_level', ['Bronze', 'Gold', 'Platinum'])->default('Bronze');
            $table->string('unit_name')->default('Sunflower');
            $table->enum('booking_scheme', ['Fixed Week', 'Floating Week', 'Full Flex'])->default('Floating Week');
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable(); // 20 years later
            $table->decimal('maintenance_fee', 15, 2)->default(600000);

            // Legacy
            $table->string('room_type')->nullable(); // e.g. Studio, 1BR
            $table->string('fixed_booking_date')->nullable(); // e.g. "1st Week August"
            $table->integer('total_night_left')->default(7);

            // Documents
            $table->string('photo_path')->nullable();
            $table->string('ktp_path')->nullable(); // KTP/KITAS
            $table->string('passport_path')->nullable();
            $table->string('other_doc_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
