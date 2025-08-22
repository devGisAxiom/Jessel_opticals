<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Low Stock Notification Settings
            [
                'key' => 'low_stock_notification_email',
                'value' => 'admin@jessalopticals.com',
                'type' => 'string',
                'group' => 'notifications',
                'description' => 'Email address to receive low stock notifications'
            ],
            [
                'key' => 'low_stock_threshold',
                'value' => '10',
                'type' => 'integer',
                'group' => 'notifications',
                'description' => 'Stock threshold for low stock notifications (items)'
            ],
            [
                'key' => 'low_stock_notifications_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'notifications',
                'description' => 'Enable/disable low stock notifications'
            ],
            [
                'key' => 'low_stock_notification_frequency',
                'value' => 'daily',
                'type' => 'string',
                'group' => 'notifications',
                'description' => 'Frequency of low stock notifications (daily, weekly)'
            ],
            
            // Company Settings
            [
                'key' => 'company_name',
                'value' => 'Jessal Opticals',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Company name'
            ],
            [
                'key' => 'company_email',
                'value' => 'info@jessalopticals.com',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Company email address'
            ],
            [
                'key' => 'company_phone',
                'value' => '+91 1234567890',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Company phone number'
            ],
            [
                'key' => 'company_address',
                'value' => '123 Main Street, City, State, PIN',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Company address'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::set(
                $setting['key'],
                $setting['value'],
                $setting['type'],
                $setting['group'],
                $setting['description']
            );
        }
    }
}
