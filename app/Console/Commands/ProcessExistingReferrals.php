<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Referral;
use App\Services\ReferralService;
use Illuminate\Console\Command;

class ProcessExistingReferrals extends Command
{
    protected $signature = 'referrals:process-existing';
    protected $description = 'Process existing users who registered with a referral code';

    public function handle(): int
    {
        $users = User::whereNotNull('referred_by')->get();

        $this->info("Found {$users->count()} users with referral codes.");

        foreach ($users as $user) {
            $existingReferral = Referral::where('referee_id', $user->id)->first();
            
            if ($existingReferral) {
                $this->line("Referral already exists for: {$user->name}");
                continue;
            }

            $referrer = User::whereHas('referralCode', function ($query) use ($user) {
                $query->where('code', strtoupper($user->referred_by));
            })->first();

            if ($referrer) {
                $referral = ReferralService::processReferral($referrer, $user, strtoupper($user->referred_by));
                if ($referral) {
                    ReferralService::markReferralAsRegistered($referral);
                    $this->line("Processed referral: {$referrer->name} -> {$user->name}");
                }
            } else {
                $this->warn("No referrer found for code: {$user->referred_by}");
            }
        }

        $this->info('Done!');
        return Command::SUCCESS;
    }
}
