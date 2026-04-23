@extends('layout_admin.admin')
@section('pageTitle', 'Kelola Anggota')

@section('content')
<div class="space-y-6 font-inknut">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-users text-primary"></i>
                Kelola Anggota
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Data anggota dari pengguna yang telah registrasi
            </p>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-3xl shadow-lg border border-primary/10 overflow-hidden">

        <div class="p-4 sm:p-6">

            <table class="datatable w-full text-sm">
                <thead>
                    <tr class="bg-primary/10 text-primary">
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left hidden md:table-cell">Email</th>
                        <th class="px-4 py-3 text-left hidden md:table-cell">Jurusan</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                    <tr class="border-b border-slate-100 hover:bg-primary/5 transition">

                        <td class="px-4 py-3 text-slate-600">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-medium text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-user text-primary text-xs"></i>
                            {{ $user->name }}
                        </td>

                        <td class="px-4 py-3 text-slate-600 hidden md:table-cell">
                            {{ $user->email }}
                        </td>

                        <td class="px-4 py-3 text-slate-600 hidden md:table-cell">
                            {{ $user->jurusan ?? '-' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($user->role === 'admin')
                                    bg-red-100 text-red-600
                                @else
                                    bg-primary/20 text-primary
                                @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex gap-2 justify-center">

                                <!-- EDIT -->
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="px-3 py-1.5 rounded-lg bg-yellow-400 hover:bg-yellow-500
                                          text-white text-xs flex items-center gap-1 transition">
                                    <i class="fa-solid fa-pen"></i>
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="delete-btn px-3 py-1.5 rounded-lg bg-red-500 hover:bg-red-600
                                               text-white text-xs flex items-center gap-1 transition">
                                        <i class="fa-solid fa-trash"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-6">
                            Belum ada anggota terdaftar
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection

