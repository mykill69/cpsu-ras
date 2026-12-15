@extends('layouts.app')

@section('title', 'Backup & Sync')

@section('content')
    <div x-data="backupManager()" class="page">
        <x-page-header title="Backup & Sync" subtitle="Copy archived files to Google Drive for safekeeping.">
            <x-slot:actions>
                <a href="{{ route('backup.synced') }}" class="btn-secondary">View synced files</a>
                <button type="button" @click="syncAll()" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Sync all files
                </button>
            </x-slot:actions>
        </x-page-header>

        <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Backup figures">
            <div class="stat flex items-start gap-3">
                <span class="stat-icon"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg></span>
                <div><p class="stat-label">Total files</p><p class="stat-value">{{ number_format($totalFiles) }}</p></div>
            </div>
            <div class="stat flex items-start gap-3">
                <span class="stat-icon bg-gold-50 text-gold-700 ring-gold-200"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></span>
                <div><p class="stat-label">Pending</p><p class="stat-value">{{ number_format($pendingTotal) }}</p></div>
            </div>
            <a href="{{ route('backup.synced') }}" class="stat flex items-start gap-3 transition hover:border-primary-300 hover:shadow-md">
                <span class="stat-icon"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg></span>
                <div><p class="stat-label">Synced</p><p class="stat-value">{{ number_format($syncedCount) }}</p></div>
            </a>
            <div class="stat flex items-start gap-3">
                <span class="stat-icon"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375" /></svg></span>
                <div><p class="stat-label">Total size</p><p class="stat-value">{{ \App\Models\File::formatBytes($totalSize) }}</p></div>
            </div>
        </section>

        <div class="panel overflow-hidden">
            <div class="panel-header">
                <h2 class="panel-title">Pending backup <span class="ml-1 font-normal text-gray-500 tabular">{{ $pendingTotal }}</span></h2>
            </div>

            <div x-data="fileTable('{{ route('backup.index') }}', @js($search))">
                @include('backup.partials.search-bar')

                <div x-ref="table" @click="navigate($event)" class="transition-opacity" :class="loading && 'opacity-50'" :aria-busy="loading.toString()">
                    @include('backup.partials.pending-table')
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Safely parse a JSON response; gives a readable error when the server
            // returns an HTML page (404/419/500) instead of JSON.
            async function readBackupJson(response) {
                const text = await response.text();
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Server returned HTTP ' + response.status + '. Please refresh the page and try again.');
                }
            }

            function backupManager() {
                return {
                    async syncAll() {
                        const result = await Swal.fire({
                            title: 'Sync All Files?',
                            text: 'This will backup all pending files to backup storage.',
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonColor: '#1a5632',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Yes, sync all!'
                        });

                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Syncing files...',
                                allowOutsideClick: false,
                                didOpen: () => Swal.showLoading()
                            });
                            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                            try {
                                const response = await fetch(@json(parse_url(route('backup.sync-all'), PHP_URL_PATH)), {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': csrf,
                                        'Accept': 'application/json'
                                    }
                                });
                                const data = await readBackupJson(response);
                                if (!data.success) {
                                    throw new Error(data.message || 'Sync failed.');
                                }
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Done!',
                                    text: data.message,
                                    confirmButtonColor: '#1a5632'
                                });
                                setTimeout(() => window.location.reload(), 1500);
                            } catch (e) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Sync failed: ' + e.message,
                                    confirmButtonColor: '#1a5632'
                                });
                            }
                        }
                    }
                }
            }

            async function syncFile(fileId) {
                Swal.fire({
                    title: 'Syncing file...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                try {
                    const response = await fetch(@json(parse_url(url('/backup'), PHP_URL_PATH)) + '/sync/' + fileId, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    });
                    const data = await readBackupJson(response);
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Synced!',
                            text: data.message,
                            confirmButtonColor: '#1a5632',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        // Force reload after Swal closes
                        setTimeout(() => {
                            window.location.reload(true);
                        }, 1500);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: data.message,
                            confirmButtonColor: '#1a5632'
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Sync failed: ' + e.message,
                        confirmButtonColor: '#1a5632'
                    });
                }
            }
        </script>
    @endpush
@endsection
