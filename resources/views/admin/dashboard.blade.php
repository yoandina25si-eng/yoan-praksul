
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="mt-2 text-gray-500">
            Selamat datang di halaman Admin.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-gray-500">Total User</h2>
            <p class="mt-3 text-3xl font-bold">{{ $totalUsers ?? 0 }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-gray-500">Total Admin</h2>
            <p class="mt-3 text-3xl font-bold">{{ $totalAdmins ?? 0 }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-gray-500">Total Pelanggan</h2>
            <p class="mt-3 text-3xl font-bold">{{ $totalCustomers ?? 0 }}</p>
        </div>
    </div>
@endsection
