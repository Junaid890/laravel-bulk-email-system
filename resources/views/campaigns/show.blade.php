@extends('layouts.app')

@section('title', $campaign->name . ' - Bulk Email System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">{{ $campaign->name }}</h2>
    <div class="d-flex gap-2">
        @if($campaign->status === 'draft')
            <form action="{{ route('campaigns.send', $campaign) }}" method="POST" onsubmit="return confirm('Send this campaign to all active subscribers?')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Send Campaign
                </button>
            </form>
            <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
        @endif
        <a href="{{ route('campaigns.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<!-- Campaign Details -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Campaign Details</h5>
            <table class="table table-borderless">
                <tr>
                    <td class="fw-semibold" style="width:150px">Subject:</td>
                    <td>{{ $campaign->subject }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Type:</td>
                    <td>
                        <span class="badge {{ $campaign->type === 'new_arrival' ? 'bg-info' : 'bg-danger' }}">
                            {{ $campaign->type === 'new_arrival' ? 'New Arrival' : 'Sale' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold">Status:</td>
                    <td>
                        @php
                            $statusColors = ['draft' => 'secondary', 'sending' => 'warning', 'sent' => 'success', 'failed' => 'danger'];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$campaign->status] ?? 'secondary' }}">
                            {{ ucfirst($campaign->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold">Created:</td>
                    <td>{{ $campaign->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @if($campaign->sent_at)
                <tr>
                    <td class="fw-semibold">Sent At:</td>
                    <td>{{ $campaign->sent_at->format('d M Y, h:i A') }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Stats</h5>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <span>Total Recipients</span>
                    <strong>{{ $campaign->total_recipients }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-success">Sent</span>
                    <strong class="text-success">{{ $campaign->sent_count }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-danger">Failed</span>
                    <strong class="text-danger">{{ $campaign->failed_count }}</strong>
                </div>
            </div>
            @if($campaign->total_recipients > 0)
                @php $progress = ($campaign->sent_count / $campaign->total_recipients) * 100; @endphp
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: {{ $progress }}%"></div>
                </div>
                <small class="text-muted mt-1">{{ number_format($progress, 1) }}% sent</small>
            @endif
        </div>
    </div>
</div>

<!-- Email Content Preview -->
<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-3">Email Content Preview</h5>
    <div class="border rounded p-3 bg-light">
        {!! nl2br(e($campaign->content)) !!}
    </div>
</div>

<!-- Campaign Logs -->
@if($campaign->campaignLogs->isNotEmpty())
<div class="card p-4">
    <h5 class="fw-bold mb-3">Sending Log</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Subscriber</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Sent At</th>
                    <th>Error</th>
                </tr>
            </thead>
            <tbody>
                @foreach($campaign->campaignLogs as $log)
                <tr>
                    <td>{{ $log->subscriber->name ?? 'N/A' }}</td>
                    <td>{{ $log->subscriber->email ?? 'N/A' }}</td>
                    <td>
                        @php
                            $logColors = ['pending' => 'warning', 'sent' => 'success', 'failed' => 'danger'];
                        @endphp
                        <span class="badge bg-{{ $logColors[$log->status] ?? 'secondary' }}">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>
                    <td>{{ $log->sent_at ? $log->sent_at->format('d M Y, h:i A') : '-' }}</td>
                    <td>{{ $log->error_message ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
