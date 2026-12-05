@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Tim</h1>
    <a href="{{ route('teams.create') }}" class="btn btn-primary">+ Tambah Tim</a>
</div>

<form action="{{ route('teams.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama tim, game, atau kota..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nama Tim</th><th>Game</th><th>Coach</th><th>Kota</th><th>Pemain</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($teams as $team)
                    <tr>
                        <td>{{ $team->name }}</td>
                        <td>{{ $team->game }}</td>
                        <td>{{ $team->coach ?? '-' }}</td>
                        <td>{{ $team->city ?? '-' }}</td>
                        <td>{{ $team->players_count }}</td>
                        <td>
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('teams.destroy', $team) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tim {{ $team->name }}? Pemainnya ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tim. Tambahkan tim pertama Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $teams->links() }}</div>
@endsection
