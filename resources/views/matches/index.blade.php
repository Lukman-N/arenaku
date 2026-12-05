@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Pertandingan</h1>
    <a href="{{ route('matches.create') }}" class="btn btn-primary">+ Tambah Pertandingan</a>
</div>

<form action="{{ route('matches.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari babak, status, atau nama turnamen..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Jadwal</th><th>Turnamen</th><th>Pertandingan</th><th>Skor</th><th>Babak</th><th>Status</th><th>Pemenang</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($matches as $match)
                    <tr>
                        <td>{{ $match->match_date->format('d M Y H:i') }}</td>
                        <td>{{ $match->tournament->name }}</td>
                        <td>{{ $match->teamA->name }} vs {{ $match->teamB->name }}</td>
                        <td><strong>{{ $match->score_a }} – {{ $match->score_b }}</strong></td>
                        <td>{{ $match->round }}</td>
                        <td><span class="badge text-bg-secondary">{{ $match->status }}</span></td>
                        <td>{{ $match->winner->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('matches.show', $match) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('matches.edit', $match) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('matches.destroy', $match) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pertandingan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pertandingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $matches->links() }}</div>
@endsection
