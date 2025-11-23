<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SafetyTip;

class SafetyTipsTableSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            "Always meet the seller in a safe, public place.",
            "Verify the animal and its documents before making payment.",
            "Do not share unnecessary personal information.",
            "Prefer cash on delivery or trusted payment methods.",
            "If possible, bring someone with you when visiting the seller.",
            "Be cautious of deals that seem too good to be true.",
        ];

        foreach ($tips as $tip) {
            SafetyTip::create(['tip' => $tip]);
        }
    }
}
