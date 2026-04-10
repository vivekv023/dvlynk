<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Services\SmsNotificationService;
use Illuminate\Console\Command;

class SendFollowUpReminders extends Command
{
    protected $signature = 'leads:send-reminders';
    protected $description = 'Send follow-up reminders to leads that need attention';

    public function __construct(
        protected SmsNotificationService $smsService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $leads = Lead::where('status', 'new')
            ->where('follow_up_at', '<=', now())
            ->where('reminder_sent', false)
            ->with('card')
            ->get();

        $count = 0;
        foreach ($leads as $lead) {
            if ($lead->card && $lead->card->user) {
                $sent = $this->smsService->sendFollowUpReminder($lead->card, $lead);
                if ($sent) {
                    $lead->update(['reminder_sent' => true]);
                    $count++;
                }
            }
        }

        $this->info("Sent {$count} follow-up reminders.");
        return Command::SUCCESS;
    }
}
