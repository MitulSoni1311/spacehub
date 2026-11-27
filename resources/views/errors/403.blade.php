@extends('layouts.app')

@section('title', 'Access denied')

@section('content')
    <div class="sh-card mx-auto max-w-lg p-8 text-center">
        <p class="text-xs font-semibold uppercase tracking-wider text-red-600">403</p>
        <h1 class="mt-2 text-2xl font-semibold text-slate-900">Access denied</h1>
        <p class="mt-3 text-sm text-slate-600">
            Your role does not include permission for this screen. Ask an admin to update staff permissions.
        </p>
        @can('admin.manage_roles')
            <a href="{{ route('admin.roles.edit') }}" class="sh-btn-primary mt-6">Manage permissions</a>
        @else
            <a href="{{ route('dashboard') }}" class="sh-btn-primary mt-6">Back to dashboard</a>
        @endcan
    </div>
@endsection