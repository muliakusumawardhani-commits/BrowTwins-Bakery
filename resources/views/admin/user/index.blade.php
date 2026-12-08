@extends('layouts.admin')

@section('title', 'Kelola User - BrowTwins Admin')

@section('content')
<div class="user-page">

    <section class="admin-heading">
        <p>PANEL ADMIN</p>
        <h1>Kelola User</h1>
        <p>Kelola dan pantau data pengguna BrowTwins.</p>
    </section>

    @if (session('success'))
        <div class="user-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="user-toolbar">
        <form
            action="{{ route('admin.user.index') }}"
            method="GET"
            class="user-search"
        >
            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama atau email user..."
                aria-label="Cari nama atau email user"
            >

            <button type="submit">Cari User</button>

            @if (request('cari'))
                <a
                    href="{{ route('admin.user.index') }}"
                    class="user-reset"
                >
                    Reset
                </a>
            @endif
        </form>
    </div>

    <section class="user-table-card">
        <div class="user-table-scroll">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama User</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Role</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="user-id">
                                #{{ $user->id_user }}
                            </td>

                            <td class="user-name">
                                {{ $user->nama }}
                            </td>

                            <td class="user-email">
                                {{ $user->email }}
                            </td>

                            <td>
                                {{ $user->alamat ?: 'Belum diisi' }}
                            </td>

                            <td>
                                <span class="user-role">
                                    {{ $user->role }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="user-empty">
                                Tidak ada data user yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="user-pagination">
            {{ $users->links() }}
        </div>
    </section>

</div>
@endsection
