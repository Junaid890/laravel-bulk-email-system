@extends('layouts.app')

@section('title', 'Campaigns - Bulk Email System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Campaigns</h2>
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Campaign
    </a>
</div>

<div class="card p-4">
    @if($campaigns->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
            <p class="text-muted">No campaigns yet. Create your first campaign!</p>
            <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create Campaign
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Sent</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($campaigns as $campaign)
                    <tr>
                        <td>{{ $campaign->id }}</td>
                        <td>
                            <a href="{{ route('campaigns.show', $campaign) }}" class="text-decoration-none fw-semibold">
                                {{ $campaign->name }}
                            </a>
                        </td>
                        <td>{{ Str::limit($campaign->subject, 40) }}</td>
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
                        <td>{{ $campaign->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($campaign->status === 'draft')
                                    <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('campaigns.send', $campaign) }}" method="POST" onsubmit="return confirm('Send this campaign to all active subscribers?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Send">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $campaigns->links() }}
    @endif
</div>
@endsection
