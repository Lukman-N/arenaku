@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Turnamen</h1>
    <a href="{{ route('tournaments.create') }}" class="btn btn-primary">+ Tambah Turnamen</a>
</div>

<form action="{{ route('tournaments.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama turnamen atau game..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nama Turnamen</th><th>Game</th><th>Hadiah</th><th>Periode</th><th>Status</th><th>Peserta</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($tournaments as $tournament)
                    <tr>
                        <td>{{ $tournament->name }}</td>
                        <td>{{ $tournament->game }}</td>
                        <td>Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}</td>
                        <td>{{ $tournament->start_date->format('d M Y') }} – {{ $tournament->end_date->format('d M Y') }}</td>
                        <td><span class="badge text-bg-info">{{ $tournament->status }}</span></td>
                        <td>{{ $tournament->teams_count }} / {{ $tournament->max_teams }}</td>
                        <td>
                            <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('tournaments.edit', $tournament) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('tournaments.destroy', $tournament) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus turnamen {{ $tournament->name }}? Pertandingan di dalamnya ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada turnamen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $tournaments->links() }}</div>
@endsection
