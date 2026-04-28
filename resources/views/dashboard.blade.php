@extends('layouts.app')

@section('title', 'Dashboard - Bulk Email System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard</h2>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                    <i class="fas fa-users text-primary fa-lg"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalSubscribers }}</h3>
                    <small class="text-muted">Total Subscribers</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                    <i class="fas fa-user-check text-success fa-lg"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $activeSubscribers }}</h3>
                    <small class="text-muted">Active Subscribers</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                    <i class="fas fa-bullhorn text-info fa-lg"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $totalCampaigns }}</h3>
                    <small class="text-muted">Total Campaigns</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                    <i class="fas fa-paper-plane text-warning fa-lg"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $sentCampaigns }}</h3>
                    <small class="text-muted">Sent Campaigns</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-bolt text-warning"></i> Quick Actions</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Campaign
                </a>
                <a href="{{ route('subscribers.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-user-plus"></i> Add Subscriber
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Campaigns -->
<div class="card p-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-clock text-primary"></i> Recent Campaigns</h5>
    @if($recentCampaigns->isEmpty())
        <p class="text-muted">No campaigns yet. Create your first campaign!</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Recipients</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCampaigns as $campaign)
                    <tr>
                        <td>
                            <a href="{{ route('campaigns.show', $campaign) }}">{{ $campaign->name }}</a>
                        </td>
                        <td>
                            <span class="badge {{ $campaign->type === 'new_arrival' ? 'bg-info' : 'bg-danger' }}">
                                {{ $campaign->type === 'new_arrival' ? 'New Arrival' : 'Sale' }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusColors = ['draft' => 'secondary', 'sending' => 'warning', 'sent' => 'success', 'failed' => 'danger'];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$campaign->status] ?? 'secondary' }}">
                                {{ ucfirst($campaign->status) }}
                            </span>
                        </td>
                        <td>{{ $campaign->sent_count }}/{{ $campaign->total_recipients }}</td>
                        <td>{{ $campaign->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
