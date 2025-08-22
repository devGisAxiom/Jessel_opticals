<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Setting;
use App\Mail\LowStockNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendLowStockNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:low-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send low stock notifications via email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if notifications are enabled
        if (!Setting::get('low_stock_notifications_enabled', true)) {
            $this->info('Low stock notifications are disabled.');
            return 0;
        }

        // Get threshold from settings
        $threshold = Setting::get('low_stock_threshold', 10);
        
        // Get notification email
        $notificationEmail = Setting::get('low_stock_notification_email', 'admin@jessalopticals.com');
        
        if (empty($notificationEmail)) {
            $this->error('Notification email not configured.');
            return 1;
        }

        // Get low stock products
        $lowStockProducts = Product::active()
            ->with('category')
            ->where('current_stock', '<=', $threshold)
            ->orderBy('current_stock', 'asc')
            ->get();

        if ($lowStockProducts->isEmpty()) {
            $this->info('No low stock products found.');
            return 0;
        }

        try {
            // Send email notification
            Mail::to($notificationEmail)->send(new LowStockNotification($lowStockProducts, $threshold));
            
            $this->info("Low stock notification sent to {$notificationEmail} for {$lowStockProducts->count()} products.");
            
            // Log the notification
            Log::info('Low stock notification sent', [
                'email' => $notificationEmail,
                'products_count' => $lowStockProducts->count(),
                'threshold' => $threshold
            ]);
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to send low stock notification: " . $e->getMessage());
            Log::error('Low stock notification failed', [
                'error' => $e->getMessage(),
                'email' => $notificationEmail
            ]);
            return 1;
        }
    }
}
