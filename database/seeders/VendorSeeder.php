<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Optical Solutions India',
                'email' => 'info@opticalsolutions.in',
                'phone' => '+91-9876543210',
                'address' => '123 MG Road, Bangalore, Karnataka 560001',
                'status' => 'active',
            ],
            [
                'name' => 'Vision Pro Distributors',
                'email' => 'sales@visionpro.co.in',
                'phone' => '+91-8765432109',
                'address' => '456 Nehru Place, New Delhi, Delhi 110019',
                'status' => 'active',
            ],
            [
                'name' => 'Lens Masters Mumbai',
                'email' => 'contact@lensmastersmumbai.com',
                'phone' => '+91-7654321098',
                'address' => '789 Andheri West, Mumbai, Maharashtra 400058',
                'status' => 'active',
            ],
            [
                'name' => 'Frame Factory Chennai',
                'email' => 'orders@framefactorychennai.in',
                'phone' => '+91-6543210987',
                'address' => '321 T Nagar, Chennai, Tamil Nadu 600017',
                'status' => 'active',
            ],
            [
                'name' => 'Premium Optics Hyderabad',
                'email' => 'info@premiumopticshyderabad.com',
                'phone' => '+91-5432109876',
                'address' => '654 Banjara Hills, Hyderabad, Telangana 500034',
                'status' => 'active',
            ],
            [
                'name' => 'Eye Care Kolkata',
                'email' => 'sales@eyecarekolkata.in',
                'phone' => '+91-4321098765',
                'address' => '987 Park Street, Kolkata, West Bengal 700016',
                'status' => 'active',
            ],
            [
                'name' => 'Optical World Pune',
                'email' => 'contact@opticalworldpune.com',
                'phone' => '+91-3210987654',
                'address' => '147 FC Road, Pune, Maharashtra 411005',
                'status' => 'active',
            ],
            [
                'name' => 'Vision Plus Ahmedabad',
                'email' => 'orders@visionplusahmedabad.in',
                'phone' => '+91-2109876543',
                'address' => '258 CG Road, Ahmedabad, Gujarat 380009',
                'status' => 'active',
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }

        echo "Vendors seeded successfully!\n";
    }
}
