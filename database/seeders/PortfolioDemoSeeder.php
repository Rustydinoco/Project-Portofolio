<?php

namespace Database\Seeders;

use App\Models\ShortLink;
use App\Models\ShortLinkClick;
use Illuminate\Database\Seeder;

class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'code' => 'demo-laravel',
                'target_url' => 'https://laravel.com/docs',
                'clicks' => [
                    ['device_type' => 'Desktop', 'browser' => 'Chrome', 'referrer_host' => 'linkedin.com', 'minutes_ago' => 42],
                    ['device_type' => 'Mobile', 'browser' => 'Safari', 'referrer_host' => 'github.com', 'minutes_ago' => 18],
                    ['device_type' => 'Desktop', 'browser' => 'Firefox', 'referrer_host' => null, 'minutes_ago' => 7],
                ],
            ],
            [
                'code' => 'demo-rabbitmq',
                'target_url' => 'https://www.rabbitmq.com/docs',
                'clicks' => [
                    ['device_type' => 'Desktop', 'browser' => 'Edge', 'referrer_host' => 'github.com', 'minutes_ago' => 30],
                    ['device_type' => 'Mobile', 'browser' => 'Chrome', 'referrer_host' => 'linkedin.com', 'minutes_ago' => 11],
                ],
            ],
            [
                'code' => 'demo-xgboost',
                'target_url' => 'https://xgboost.readthedocs.io/en/stable/',
                'clicks' => [
                    ['device_type' => 'Desktop', 'browser' => 'Chrome', 'referrer_host' => 'streamlit.io', 'minutes_ago' => 25],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $link = ShortLink::firstOrCreate(
                ['code' => $sample['code']],
                [
                    'target_url' => $sample['target_url'],
                    'creator_token' => null,
                    'is_seeded' => true,
                    'click_count' => count($sample['clicks']),
                    'expires_at' => null,
                ],
            );

            if ($link->clicks()->count() === 0) {
                foreach ($sample['clicks'] as $click) {
                    ShortLinkClick::create([
                        'short_link_id' => $link->id,
                        'device_type' => $click['device_type'],
                        'browser' => $click['browser'],
                        'referrer_host' => $click['referrer_host'],
                        'clicked_at' => now()->subMinutes($click['minutes_ago']),
                    ]);
                }
            }
        }
    }
}
