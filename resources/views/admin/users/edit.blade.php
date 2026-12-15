
@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-default">Edit User</h1>
    <p class="mt-1 text-sm text-muted">Perbarui informasi pengguna Yoane.</p>
</div>

<div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm">

    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label class="mb-2 block font-medium">Nama User</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $user->name) }}"
                   class="w-full rounded-lg border border-gray-300 px-4 py-3">

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="mb-2 block font-medium">Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full rounded-lg border border-gray-300 px-4 py-3">

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="mb-2 block font-medium">Password Baru</label>
            <input type="password"
                   name="password"
                   class="w-full rounded-lg border border-gray-300 px-4 py-3"
                   placeholder="Kosongkan jika tidak ingin mengganti password">

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-2 text-sm text-gray-500">
                Password lama tetap digunakan jika kolom ini dikosongkan.
            </p>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="rounded-lg bg-primary px-5 py-3 font-semibold text-white">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 font-semibold">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

