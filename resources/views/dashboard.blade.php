@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $canSeeLogs = auth()->user()->hasRole(['administrator', 'records_officer']);
    $maxDay = max(1, collect($uploadsByDay)->max('count'));
    $monthTotal = collect($uploadsByDay)->sum('count');
@endphp

@section('content')
    <div x-data="dashboardData()" x-init="init()" class="page">

        <x-page-header :title="$greeting . ', ' . auth()->user()->first_name" subtitle="Here's what's moving through the archive today.">
            <x-slot:actions>
                <button type="button" @click="refreshData()" class="btn-ghost btn-sm" :disabled="loading" title="Refresh now">
                    <svg class="h-3.5 w-3.5" :class="loading && 'animate-spin'" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span class="text-gray-500">Updated <span class="tabular" x-text="updatedLabel"></span></span>
                </button>
                <a href="{{ route('drive.index') }}" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    Upload records
                </a>
            </x-slot:actions>
        </x-page-header>

        <!-- Key figures -->
        <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Key figures">
            <div class="stat flex items-start gap-3">
                <span class="stat-icon">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" /></svg>
                </span>
                <div class="min-w-0">
                    <p class="stat-label">Folders</p>
                    <p class="stat-value" x-text="fmt(stats.total_folders)">{{ number_format($stats['total_folders']) }}</p>
                    <p class="stat-meta">Across all departments</p>
                </div>
            </div>
            <div class="stat flex items-start gap-3">
                <span class="stat-icon">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                </span>
                <div class="min-w-0">
                    <p class="stat-label">Files</p>
                    <p class="stat-value" x-text="fmt(stats.total_files)">{{ number_format($stats['total_files']) }}</p>
                    <p class="stat-meta"><span class="font-medium text-primary-700" x-text="'+' + fmt(stats.uploads_this_week)"></span> this week</p>
                </div>
            </div>
            <div class="stat flex items-start gap-3">
                <span class="stat-icon">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </span>
                <div class="min-w-0">
                    <p class="stat-label">Active users</p>
                    <p class="stat-value" x-text="fmt(stats.total_users)">{{ number_format($stats['total_users']) }}</p>
                    <p class="stat-meta">With sign-in access</p>
                </div>
            </div>
            <div class="stat flex items-start gap-3">
                <span class="stat-icon bg-gold-50 text-gold-700 ring-gold-200">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" /></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="stat-label">Storage</p>
                        <p class="text-[11px] text-gray-500 tabular" x-text="stats.storage_usage.percentage + '%'"></p>
                    </div>
                    <p class="stat-value" x-text="stats.storage_usage.formatted_used">{{ $stats['storage_usage']['formatted_used'] }}</p>
                    <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-gray-100" role="progressbar"
                        :aria-valuenow="stats.storage_usage.percentage" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-full rounded-full transition-[width] duration-500"
                            :class="stats.storage_usage.percentage >= 85 ? 'bg-red-600' : (stats.storage_usage.percentage >= 70 ? 'bg-gold-500' : 'bg-primary-600')"
                            :style="'width:' + Math.max(stats.storage_usage.percentage, 0.5) + '%'"></div>
                    </div>
                    <p class="stat-meta">of <span x-text="stats.storage_usage.formatted_total"></span> · <a href="{{ route('backup.index') }}" class="font-medium text-primary-700 hover:underline">Backup</a></p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <div class="space-y-4 xl:col-span-2">

                <!-- Upload volume, last 30 days -->
                <section class="panel">
                    <div class="panel-header">
                        <h2 class="panel-title">Uploads, last 30 days</h2>
                        <p class="text-xs text-gray-500"><span class="font-medium text-gray-900 tabular">{{ number_format($monthTotal) }}</span> {{ Str::plural('file', $monthTotal) }}</p>
                    </div>
                    <div class="px-4 pb-3 pt-4">
                        @if ($monthTotal === 0)
                            <div class="flex items-center gap-3 rounded-lg border border-dashed border-gray-200 px-4 py-4 text-sm text-gray-500">
                                <svg class="h-5 w-5 shrink-0 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                                Nothing uploaded in the last 30 days.
                                <a href="{{ route('drive.index') }}" class="ml-auto font-medium text-primary-700 hover:underline">Upload records</a>
                            </div>
                        @else
                            <div class="flex h-28 items-end gap-[3px]" role="img"
                                aria-label="Daily uploads over the last 30 days, {{ $monthTotal }} in total">
                                @foreach ($uploadsByDay as $day)
                                    <div class="group relative flex h-full flex-1 items-end">
                                        <div class="w-full rounded-t-[2px] {{ $loop->last ? 'bg-gold-500' : 'bg-primary-600/80 group-hover:bg-primary-700' }}"
                                            style="height: {{ $day['count'] ? max(3, round($day['count'] / $maxDay * 100)) : 0 }}%"></div>
                                        @if (!$day['count'])
                                            <div class="absolute inset-x-0 bottom-0 h-px bg-gray-200"></div>
                                        @endif
                                        <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-1.5 -translate-x-1/2 whitespace-nowrap rounded bg-gray-900 px-2 py-1 text-[11px] text-white opacity-0 transition-opacity group-hover:opacity-100">
                                            {{ $day['label'] }} · {{ $day['count'] }} {{ Str::plural('file', $day['count']) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2 flex justify-between text-[11px] text-gray-400 tabular">
                                <span>{{ $uploadsByDay[0]['label'] }}</span>
                                <span>{{ $uploadsByDay[14]['label'] }}</span>
                                <span>Today</span>
                            </div>
                        @endif
                    </div>
                </section>

                <!-- Recent uploads -->
                <section class="panel overflow-hidden">
                    <div class="panel-header">
                        <h2 class="panel-title">Recent uploads</h2>
                        <a href="{{ route('drive.index') }}" class="text-xs font-medium text-primary-700 hover:underline">Open Drive</a>
                    </div>

                    <template x-if="stats.recent_uploads.length === 0">
                        <div class="px-4 py-8 text-center">
                            <p class="text-sm font-medium text-gray-900">No files yet</p>
                            <p class="mt-1 text-sm text-gray-500">Uploads will appear here as soon as someone adds a record.</p>
                        </div>
                    </template>

                    <div x-show="stats.recent_uploads.length" class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50/80 text-left text-[11px] uppercase tracking-wider text-gray-500">
                                    <th scope="col" class="px-4 py-2 font-medium">Name</th>
                                    <th scope="col" class="hidden px-3 py-2 font-medium md:table-cell">Uploaded by</th>
                                    <th scope="col" class="hidden px-3 py-2 text-right font-medium sm:table-cell">Size</th>
                                    <th scope="col" class="px-3 py-2 text-right font-medium">Date</th>
                                    <th scope="col" class="px-4 py-2"><span class="sr-only">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="file in stats.recent_uploads" :key="file.id">
                                    <tr class="group hover:bg-primary-50/40">
                                        <td class="w-full max-w-0 px-4 py-2">
                                            <div class="flex items-center gap-3">
                                                <span class="inline-flex h-6 w-11 shrink-0 items-center justify-center rounded font-mono text-[10px] font-medium uppercase"
                                                    :class="extClass(file.extension)" x-text="(file.extension || 'file').slice(0, 4)"></span>
                                                <span class="truncate font-medium text-gray-900" :title="file.original_name"
                                                    x-text="file.original_name"></span>
                                            </div>
                                        </td>
                                        <td class="hidden whitespace-nowrap px-3 py-2 text-gray-600 md:table-cell"
                                            x-text="file.uploader || '—'"></td>
                                        <td class="hidden whitespace-nowrap px-3 py-2 text-right text-gray-600 tabular sm:table-cell"
                                            x-text="file.formatted_size"></td>
                                        <td class="whitespace-nowrap px-3 py-2 text-right text-gray-600 tabular"
                                            x-text="shortDate(file.created_at)"></td>
                                        <td class="whitespace-nowrap px-4 py-2 text-right">
                                            <a :href="driveBaseUrl + '/download/' + file.id"
                                                class="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-primary-700"
                                                :aria-label="'Download ' + file.original_name" title="Download">
                                                <svg class="inline h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- Activity feed -->
            <section class="panel flex flex-col xl:max-h-[calc(100vh-8rem)] xl:sticky xl:top-16">
                <div class="panel-header">
                    <h2 class="panel-title">Activity</h2>
                    @if ($canSeeLogs)
                        <a href="{{ route('activity-logs.index') }}" class="text-xs font-medium text-primary-700 hover:underline">Full log</a>
                    @endif
                </div>

                <template x-if="stats.recent_activities.length === 0">
                    <p class="px-4 py-8 text-center text-sm text-gray-500">No activity recorded yet.</p>
                </template>

                <ol class="flex-1 overflow-y-auto px-4 py-1">
                    <template x-for="(activity, i) in stats.recent_activities" :key="activity.id">
                        <li class="relative flex gap-2.5 py-2">
                            <span x-show="i !== stats.recent_activities.length - 1"
                                class="absolute left-[13px] top-9 bottom-0 w-px bg-gray-100" aria-hidden="true"></span>
                            <span class="relative flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-semibold"
                                :class="activity.causer_name === 'System' ? 'bg-gray-100 text-gray-500' : 'bg-primary-50 text-primary-800 ring-1 ring-primary-100'"
                                x-text="activity.causer_initials"></span>
                            <div class="min-w-0 flex-1 pt-0.5">
                                <p class="text-sm leading-snug text-gray-600">
                                    <span class="font-medium text-gray-900" x-text="activity.causer_name"></span>
                                    <span x-text="lowerFirst(activity.description)"></span>
                                </p>
                                <p x-show="activity.subject_name" class="mt-1 truncate text-xs text-gray-500">
                                    <span class="text-gray-400" x-text="activity.subject_type"></span>
                                    <span class="text-gray-700" x-text="activity.subject_name"></span>
                                </p>
                                <time class="mt-0.5 block text-[11px] text-gray-400" :datetime="activity.created_at"
                                    :title="new Date(activity.created_at).toLocaleString()"
                                    x-text="timeAgo(activity.created_at)"></time>
                            </div>
                        </li>
                    </template>
                </ol>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardData() {
                return {
                    stats: @json($stats),
                    loading: false,
                    updatedAt: new Date(),
                    now: Date.now(),
                    driveBaseUrl: @json(parse_url(url('/drive'), PHP_URL_PATH)),
                    statsUrl: @json(parse_url(route('dashboard.stats'), PHP_URL_PATH)),

                    init() {
                        setInterval(() => this.refreshData(), 30000);
                        setInterval(() => this.now = Date.now(), 15000);
                    },

                    get updatedLabel() {
                        return this.updatedAt.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                    },

                    async refreshData() {
                        if (this.loading || document.hidden) return;
                        this.loading = true;
                        try {
                            const response = await fetch(this.statsUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) throw new Error(response.status);
                            this.stats = await response.json();
                            this.updatedAt = new Date();
                        } catch (error) {
                            console.error('Failed to refresh dashboard data:', error);
                        } finally {
                            this.loading = false;
                        }
                    },

                    fmt(n) {
                        return Number(n || 0).toLocaleString();
                    },

                    shortDate(value) {
                        const d = new Date(value);
                        const sameYear = d.getFullYear() === new Date().getFullYear();
                        return d.toLocaleDateString([], sameYear ? { month: 'short', day: 'numeric' } : { year: 'numeric', month: 'short', day: 'numeric' });
                    },

                    timeAgo(value) {
                        const seconds = Math.round((this.now - new Date(value).getTime()) / 1000);
                        if (seconds < 60) return 'just now';
                        const minutes = Math.round(seconds / 60);
                        if (minutes < 60) return minutes + ' min ago';
                        const hours = Math.round(minutes / 60);
                        if (hours < 24) return hours + (hours === 1 ? ' hour ago' : ' hours ago');
                        const days = Math.round(hours / 24);
                        if (days < 7) return days === 1 ? 'yesterday' : days + ' days ago';
                        return this.shortDate(value);
                    },

                    lowerFirst(text) {
                        if (!text) return '';
                        return text.charAt(0).toLowerCase() + text.slice(1);
                    },

                    extClass(ext) {
                        const groups = {
                            'bg-red-50 text-red-700': ['pdf'],
                            'bg-sky-50 text-sky-700': ['doc', 'docx', 'odt', 'rtf', 'txt'],
                            'bg-emerald-50 text-emerald-700': ['xls', 'xlsx', 'csv', 'ods'],
                            'bg-orange-50 text-orange-700': ['ppt', 'pptx', 'odp'],
                            'bg-violet-50 text-violet-700': ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'tif', 'tiff'],
                        };
                        for (const [cls, list] of Object.entries(groups)) {
                            if (list.includes(ext)) return cls;
                        }
                        return 'bg-gray-100 text-gray-600';
                    },
                }
            }
        </script>
    @endpush
@endsection
