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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, number, boolean, textarea
            $table->string('group')->default('general'); // general, homepage, maintenance
            $table->string('label');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            [
                'key' => 'homepage_active_users',
                'value' => '120',
                'type' => 'number',
                'group' => 'homepage',
                'label' => 'Active Users Count',
                'description' => 'Number of active users displayed on homepage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'homepage_network_uptime',
                'value' => '98.9',
                'type' => 'number',
                'group' => 'homepage',
                'label' => 'Network Uptime Percentage',
                'description' => 'Network uptime percentage displayed on homepage (e.g., 98.9 for 98.9%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'maintenance_message_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'maintenance',
                'label' => 'Show Maintenance Message',
                'description' => 'Display scheduled maintenance message on homepage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'maintenance_message',
                'value' => 'Scheduled Maintenance: October 20, 2025, 2:00 AM - 4:00 AM. We apologize for any inconvenience.',
                'type' => 'textarea',
                'group' => 'maintenance',
                'label' => 'Maintenance Message',
                'description' => 'Message displayed on homepage during scheduled maintenance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
