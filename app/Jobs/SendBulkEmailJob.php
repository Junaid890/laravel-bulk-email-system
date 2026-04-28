<?php

namespace App\Jobs;

use App\Mail\NewArrivalMail;
use App\Mail\SaleMail;
use App\Models\Campaign;
use App\Models\CampaignLog;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBulkEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(
        public Campaign $campaign,
        public Subscriber $subscriber
    ) {}

    public function handle(): void
    {
        $log = CampaignLog::where('campaign_id', $this->campaign->id)
            ->where('subscriber_id', $this->subscriber->id)
            ->first();

        try {
            $mailable = match ($this->campaign->type) {
                'new_arrival' => new NewArrivalMail($this->campaign, $this->subscriber),
                'sale' => new SaleMail($this->campaign, $this->subscriber),
            };

            Mail::to($this->subscriber->email)->send($mailable);

            if ($log) {
                $log->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }

            $this->campaign->increment('sent_count');

            $remaining = CampaignLog::where('campaign_id', $this->campaign->id)
                ->where('status', 'pending')
                ->count();

            if ($remaining === 0) {
                $this->campaign->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }
        } catch (\Exception $e) {
            if ($log) {
                $log->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }

            $this->campaign->increment('failed_count');
        }
    }
}
