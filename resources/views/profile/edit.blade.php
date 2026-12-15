@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="page">
    <x-page-header title="Profile" subtitle="Manage your account details, password and access." />

    <div class="grid gap-4 xl:grid-cols-2">
        <div class="panel panel-body">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="panel panel-body">
            @include('profile.partials.update-password-form')
        </div>

        <div class="panel panel-body xl:col-span-2">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
