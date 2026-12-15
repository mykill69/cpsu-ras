{{--
    Standard page header, used at the top of every app page.

    <x-page-header title="Users" subtitle="Who can sign in…">
        <x-slot:actions> <button class="btn-primary">Add user</button> </x-slot:actions>
    </x-page-header>
--}}
@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'page-header']) }}>
    <div class="min-w-0">
        <h1 class="page-title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
    @isset($actions)
        <div class="page-actions">{{ $actions }}</div>
    @endisset
</div>
