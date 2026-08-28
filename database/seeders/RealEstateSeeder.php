<?php

namespace Database\Seeders;

use App\Models\RealEstateInvestment;
use App\Models\RealEstateProperty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RealEstateSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing seed data before re-seeding
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        RealEstateInvestment::truncate();
        RealEstateProperty::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $properties = [
            [
                'name'               => 'Luxury Miami Condo',
                'location'           => 'Miami, FL · USA',
                'description'        => 'A stunning beachfront condo with panoramic ocean views. Features open-plan living, smart home technology and resort-style amenities. Steps from South Beach with world-class dining and nightlife nearby.',
                'image'              => null,
                'images'             => [],
                'features'           => ['3 Beds', '2 Baths', '2,100 sqft', 'Beachfront', 'Smart Home', 'Resort Pool'],
                'property_value'     => 2400000.00,
                'roi_percentage'     => 12.40,
                'total_tokens'       => 4200,
                'tokens_sold'        => 1680,
                'token_price'        => 571.43,
                'min_investment'     => 500.00,
                'max_investment'     => 240000.00,
                'increment_interval' => 'Daily',
                'increment_type'     => 'Percentage',
                'increment_amount'   => 0.0340,
                'expiration_days'    => 365,
                'tag'                => 'HOT',
                'status'             => 'active',
            ],
            [
                'name'               => 'Dubai Marina Villa',
                'location'           => 'Dubai Marina, Dubai · UAE',
                'description'        => 'An ultra-luxury villa in the heart of Dubai Marina. Floor-to-ceiling windows, private pool and direct marina access. Tax-free returns with a Tier-1 hospitality management operator.',
                'image'              => null,
                'images'             => [],
                'features'           => ['5 Beds', '4 Baths', '4,800 sqft', 'Private Pool', 'Marina Access', 'Tax-Free'],
                'property_value'     => 3600000.00,
                'roi_percentage'     => 14.20,
                'total_tokens'       => 7200,
                'tokens_sold'        => 2900,
                'token_price'        => 500.00,
                'min_investment'     => 500.00,
                'max_investment'     => 360000.00,
                'increment_interval' => 'Daily',
                'increment_type'     => 'Percentage',
                'increment_amount'   => 0.0389,
                'expiration_days'    => 365,
                'tag'                => 'TOP',
                'status'             => 'active',
            ],
            [
                'name'               => 'London Office Tower',
                'location'           => 'Central London · UK',
                'description'        => 'Grade-A commercial tower in central London. Long-term blue-chip tenants on 5-year leases, excellent transport links and stunning city skyline views. BREEAM Excellent certified.',
                'image'              => null,
                'images'             => [],
                'features'           => ['12,400 sqft', 'Grade-A Offices', 'Blue-chip Tenants', 'City Views', 'BREEAM Certified', 'Direct Tube Access'],
                'property_value'     => 8900000.00,
                'roi_percentage'     => 9.80,
                'total_tokens'       => 18000,
                'tokens_sold'        => 11500,
                'token_price'        => 494.44,
                'min_investment'     => 1000.00,
                'max_investment'     => 890000.00,
                'increment_interval' => 'Weekly',
                'increment_type'     => 'Percentage',
                'increment_amount'   => 0.1885,
                'expiration_days'    => 730,
                'tag'                => 'NEW',
                'status'             => 'active',
            ],
            [
                'name'               => 'New York Penthouse',
                'location'           => 'Manhattan, NY · USA',
                'description'        => 'Iconic Manhattan penthouse with 360-degree skyline views. Private wraparound terrace, chef\'s kitchen and full white-glove concierge service. Located in the prestigious Midtown East corridor.',
                'image'              => null,
                'images'             => [],
                'features'           => ['4 Beds', '3 Baths', '3,600 sqft', 'Private Terrace', '360° Views', 'Concierge'],
                'property_value'     => 12500000.00,
                'roi_percentage'     => 8.60,
                'total_tokens'       => 25000,
                'tokens_sold'        => 9800,
                'token_price'        => 500.00,
                'min_investment'     => 1000.00,
                'max_investment'     => 1250000.00,
                'increment_interval' => 'Monthly',
                'increment_type'     => 'Percentage',
                'increment_amount'   => 0.7167,
                'expiration_days'    => 548,
                'tag'                => '',
                'status'             => 'active',
            ],
            [
                'name'               => 'Paris City Apartment',
                'location'           => '7th Arrondissement, Paris · France',
                'description'        => 'Elegant Haussmann-style apartment steps from the Eiffel Tower. Soaring ceilings, herringbone parquet floors and Juliet balconies with iconic views. A rare asset in one of the world\'s most desirable neighbourhoods.',
                'image'              => null,
                'images'             => [],
                'features'           => ['2 Beds', '2 Baths', '1,400 sqft', 'Eiffel Views', 'Parquet Floors', 'Haussmann Architecture'],
                'property_value'     => 950000.00,
                'roi_percentage'     => 11.20,
                'total_tokens'       => 1900,
                'tokens_sold'        => 760,
                'token_price'        => 500.00,
                'min_investment'     => 250.00,
                'max_investment'     => 95000.00,
                'increment_interval' => 'Daily',
                'increment_type'     => 'Percentage',
                'increment_amount'   => 0.0307,
                'expiration_days'    => 365,
                'tag'                => '',
                'status'             => 'active',
            ],
        ];

        foreach ($properties as $data) {
            RealEstateProperty::create($data);
        }

        $this->command->info('5 real estate properties created.');

        // Create sample investments if at least one user exists
        $user = User::first();

        if (!$user) {
            $this->command->warn('No users found — skipping sample investments.');
            return;
        }

        $createdProperties = RealEstateProperty::orderBy('id')->take(5)->get();

        $investmentData = [
            ['amount' => 5000.00,  'tokens' => 4,  'profit_earned' => 210.50,  'days_ago' => 45],
            ['amount' => 12000.00, 'tokens' => 8,  'profit_earned' => 480.00,  'days_ago' => 30],
            ['amount' => 3000.00,  'tokens' => 1,  'profit_earned' => 135.00,  'days_ago' => 20],
            ['amount' => 8000.00,  'tokens' => 5,  'profit_earned' => 576.00,  'days_ago' => 60],
            ['amount' => 2500.00,  'tokens' => 3,  'profit_earned' => 61.25,   'days_ago' => 10],
        ];

        foreach ($createdProperties as $index => $property) {
            $data      = $investmentData[$index];
            $activated = Carbon::now()->subDays($data['days_ago']);
            $expire    = $activated->copy()->addDays($property->expiration_days);

            RealEstateInvestment::create([
                'user_id'      => $user->id,
                'property_id'  => $property->id,
                'amount'       => $data['amount'],
                'tokens'       => $data['tokens'],
                'profit_earned'=> $data['profit_earned'],
                'status'       => 'active',
                'activated_at' => $activated,
                'expire_date'  => $expire,
                'last_growth'  => Carbon::now()->subHours(2),
            ]);
        }

        $this->command->info("5 sample investments created for user #{$user->id} ({$user->name}).");
    }
}
