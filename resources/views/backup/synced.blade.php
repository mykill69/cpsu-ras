@extends('layouts.app')

@section('title', 'Synced Files')


@section('content')
<div class="page">
    <x-page-header title="Synced Files" :subtitle="number_format($total) . ' ' . Str::plural('file', $total) . ' backed up to Google Drive.'">
        <x-slot:actions>
            <a href="{{ route('backup.index') }}" class="btn-secondary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Back to Backup
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="panel overflow-hidden" x-data="fileTable('{{ route('backup.synced') }}', @js($search))">
        @include('backup.partials.search-bar')

        <div x-ref="table" @click="navigate($event)" class="transition-opacity" :class="loading && 'opacity-50'" :aria-busy="loading.toString()">
            @include('backup.partials.synced-table')
        </div>
    </div>
</div>
@endsection
