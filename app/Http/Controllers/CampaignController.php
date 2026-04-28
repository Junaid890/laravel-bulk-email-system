<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkEmailJob;
use App\Models\Campaign;
use App\Models\CampaignLog;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(20);
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'type' => 'required|in:new_arrival,sale',
            'content' => 'required|string',
        ]);

        Campaign::create($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('campaignLogs.subscriber');
        return view('campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign)
    {
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'type' => 'required|in:new_arrival,sale',
            'content' => 'required|string',
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    public function send(Campaign $campaign)
    {
        if ($campaign->status !== 'draft') {
            return redirect()->route('campaigns.show', $campaign)
                ->with('error', 'This campaign has already been sent or is currently sending.');
        }

        $subscribers = Subscriber::active()->get();

        if ($subscribers->isEmpty()) {
            return redirect()->route('campaigns.show', $campaign)
                ->with('error', 'No active subscribers found.');
        }

        $campaign->update([
            'status' => 'sending',
            'total_recipients' => $subscribers->count(),
        ]);

        foreach ($subscribers as $subscriber) {
            CampaignLog::create([
                'campaign_id' => $campaign->id,
                'subscriber_id' => $subscriber->id,
                'status' => 'pending',
            ]);

            SendBulkEmailJob::dispatch($campaign, $subscriber);
        }

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campaign is being sent to ' . $subscribers->count() . ' subscribers!');
    }

    public function dashboard()
    {
        $totalSubscribers = Subscriber::count();
        $activeSubscribers = Subscriber::active()->count();
        $totalCampaigns = Campaign::count();
        $sentCampaigns = Campaign::where('status', 'sent')->count();
        $recentCampaigns = Campaign::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalSubscribers',
            'activeSubscribers',
            'totalCampaigns',
            'sentCampaigns',
            'recentCampaigns'
        ));
    }
}
