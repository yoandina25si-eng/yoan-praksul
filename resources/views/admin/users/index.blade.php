
@extends('layouts.admin')

@section('title', 'Data User')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-default">Data User</h1>
        <p class="mt-1 text-sm text-muted">Kelola data pengguna Yoane.</p>
    </div>

    <a href="{{ route('admin.users.create') }}"
       class="rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-white">
        + Tambah User
    </a>
</div>

@if(session('success'))
    <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto rounded-xl bg-white p-5 shadow-sm">
    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b text-muted">
                <th class="px-4 py-3">No.</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Tanggal Dibuat</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr class="border-b">
                    <td class="px-4 py-3">
                        {{ $users->firstItem() + $loop->index }}
                    </td>
                    <td class="px-4 py-3 font-medium">
                        {{ $user->name }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $user->email }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $user->created_at?->format('d-m-Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="font-semibold text-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="font-semibold text-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-muted">
                        Belum ada data user.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-5">
        {{ $users->links() }}
    </div>
</div>
@endsection

