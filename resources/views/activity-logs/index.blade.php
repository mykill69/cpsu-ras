@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
@php
    $logStats = [
        ['label' => 'Total activities', 'value' => $stats['total'], 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'gold' => false],
        ['label' => 'Today', 'value' => $stats['today'], 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'gold' => true],
        ['label' => 'Last 7 days', 'value' => $stats['week'], 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'gold' => false],
        ['label' => 'Last 30 days', 'value' => $stats['month'], 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'gold' => false],
        ['label' => 'Active users', 'value' => $stats['users'], 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z', 'gold' => false],
    ];
@endphp
    <div x-data="activityLogManager()" x-init="init()" class="page">
        <x-page-header title="Activity Logs" subtitle="Every upload, change and sign-in, with who did it and when.">
            @if (auth()->user()->canManageUsers())
                <x-slot:actions>
                    <button type="button" @click="clearAllLogs()" class="btn-secondary text-red-700 hover:border-red-300 hover:bg-red-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Clear all logs
                    </button>
                </x-slot:actions>
            @endif
        </x-page-header>

        <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5" aria-label="Activity figures">
            @foreach ($logStats as $s)
                <div class="stat flex items-start gap-3">
                    <span class="stat-icon {{ $s['gold'] ? 'bg-gold-50 text-gold-700 ring-gold-200' : '' }}">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}" /></svg>
                    </span>
                    <div class="min-w-0">
                        <p class="stat-label truncate">{{ $s['label'] }}</p>
                        <p class="stat-value">{{ number_format($s['value']) }}</p>
                    </div>
                </div>
            @endforeach
        </section>

        <!-- Activity Log Table -->
        <div class="panel overflow-hidden">
            <div class="toolbar">
                <div class="relative w-full sm:w-64">
                    <label for="log-search" class="sr-only">Search activities</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" /></svg>
                    <input id="log-search" type="search" x-model="search" @input.debounce.500="filterLogs" placeholder="Search activities" class="input pl-9">
                </div>
                <label for="log-type" class="sr-only">Log type</label>
                <select id="log-type" x-model="logType" @change="filterLogs" class="select">
                    <option value="">All types</option>
                    @foreach ($logTypes as $type)
                        <option value="{{ $type }}">{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
                <label for="log-event" class="sr-only">Event</label>
                <select id="log-event" x-model="event" @change="filterLogs" class="select">
                    <option value="">All events</option>
                    @foreach ($eventTypes as $eventType)
                        <option value="{{ $eventType }}">{{ ucfirst($eventType) }}</option>
                    @endforeach
                </select>
                <label for="log-user" class="sr-only">User</label>
                <select id="log-user" x-model="user" @change="filterLogs" class="select max-w-[12rem]">
                    <option value="">All users</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-1.5">
                    <label for="log-from" class="sr-only">From date</label>
                    <input id="log-from" type="date" x-model="dateFrom" @change="filterLogs" class="input w-auto px-2 text-xs">
                    <span class="text-xs text-gray-400">to</span>
                    <label for="log-to" class="sr-only">To date</label>
                    <input id="log-to" type="date" x-model="dateTo" @change="filterLogs" class="input w-auto px-2 text-xs">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full w-full divide-y divide-primary-100">
                    <thead class="bg-gray-50/80">
                        <tr>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">Activity</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">User</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">Event</th>
                            <th class="px-4 py-2.5 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">Date & Time</th>
                            <th class="px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-primary-50" id="activity-logs-body">
                        @include('activity-logs.partials.table')
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-2.5 border-t border-primary-100" id="pagination-links">
                {{ $activities->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function activityLogManager() {
    return {
        search: '',
        logType: '',
        event: '',
        user: '',
        dateFrom: '',
        dateTo: '',

        init() {
            this.bindPaginationLinks();
        },

        filterLogs() {
            this.fetchLogs(1);
        },

        async fetchLogs(page = 1) {
            const params = new URLSearchParams();
            if (this.search) params.set('search', this.search);
            if (this.logType) params.set('log_type', this.logType);
            if (this.event) params.set('event', this.event);
            if (this.user) params.set('user', this.user);
            if (this.dateFrom) params.set('date_from', this.dateFrom);
            if (this.dateTo) params.set('date_to', this.dateTo);
            params.set('page', page);

            // Show loading state
            document.querySelector('#activity-logs-body').style.opacity = '0.5';

            try {
                const response = await fetch('{{ route('activity-logs.index') }}?' + params.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    // Update table
                    if (data.table) {
                        document.querySelector('#activity-logs-body').innerHTML = data.table;
                    }
                    
                    // Update pagination
                    if (data.pagination) {
                        document.querySelector('#pagination-links').innerHTML = data.pagination;
                    }
                    
                    // Re-bind pagination links
                    this.bindPaginationLinks();
                } else {
                    console.error('Error:', data.message);
                }
            } catch (e) {
                console.error('Search failed:', e);
            } finally {
                // Restore opacity
                document.querySelector('#activity-logs-body').style.opacity = '1';
            }
        },

        bindPaginationLinks() {
            // Remove existing event listeners
            document.querySelectorAll('#pagination-links a').forEach(link => {
                link.removeEventListener('click', this.handlePaginationClick);
            });

            // Add new event listeners
            document.querySelectorAll('#pagination-links a').forEach(link => {
                link.addEventListener('click', this.handlePaginationClick.bind(this));
            });
        },

        handlePaginationClick(e) {
            e.preventDefault();
            
            const url = new URL(e.currentTarget.href);
            const page = url.searchParams.get('page') || 1;
            
            this.fetchLogs(page);
        },

        async viewDetails(activityId) {
            try {
                const response = await fetch(@json(parse_url(url('/activity-logs'), PHP_URL_PATH)) + '/' + activityId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const activity = data.activity;
                    let html = '<div class="text-left space-y-3">';
                    html += '<p><strong>Description:</strong> ' + activity.description + '</p>';
                    html += '<p><strong>Event:</strong> ' + (activity.event || 'N/A') + '</p>';
                    html += '<p><strong>Log Name:</strong> ' + activity.log_name + '</p>';
                    html += '<p><strong>User:</strong> ' + (activity.causer ? activity.causer.name : 'System') + '</p>';
                    html += '<p><strong>Date:</strong> ' + new Date(activity.created_at).toLocaleString() + '</p>';
                    html += '</div>';

                    Swal.fire({
                        title: 'Activity Details',
                        html: html,
                        width: '600px',
                        confirmButtonColor: '#1a5632',
                        confirmButtonText: 'Close'
                    });
                }
            } catch (e) {
                console.error('Failed to load activity details:', e);
            }
        },

        async deleteLog(activityId) {
            const result = await Swal.fire({
                title: 'Delete Log?',
                text: 'Are you sure you want to delete this activity log?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#1a5632',
                confirmButtonText: 'Yes, delete!'
            });

            if (result.isConfirmed) {
                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                try {
                    const response = await fetch(@json(parse_url(url('/activity-logs'), PHP_URL_PATH)) + '/' + activityId, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            confirmButtonColor: '#1a5632',
                            timer: 1500
                        });
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to delete log',
                        confirmButtonColor: '#1a5632'
                    });
                }
            }
        },

        async clearAllLogs() {
            const result = await Swal.fire({
                title: 'Clear All Logs?',
                text: 'This will delete all activity logs. This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#1a5632',
                confirmButtonText: 'Yes, clear all!'
            });

            if (result.isConfirmed) {
                const csrf = document.querySelector('meta[name="csrf-token"]').content;
                try {
                    const response = await fetch(@json(parse_url(route('activity-logs.clear-all'), PHP_URL_PATH)), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        },
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Cleared!',
                            text: data.message,
                            confirmButtonColor: '#1a5632',
                            timer: 1500
                        });
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to clear logs',
                        confirmButtonColor: '#1a5632'
                    });
                }
            }
        }
    }
}
</script>
@endpush