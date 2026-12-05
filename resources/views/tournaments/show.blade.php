@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $tournament->name }}</h1>
    <div>
        <a href="{{ route('tournaments.edit', $tournament) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('tournaments.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card mb-4"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Game</dt><dd class="col-sm-9">{{ $tournament->game }}</dd>
        <dt class="col-sm-3">Total Hadiah</dt><dd class="col-sm-9">Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}</dd>
        <dt class="col-sm-3">Periode</dt><dd class="col-sm-9">{{ $tournament->start_date->format('d M Y') }} – {{ $tournament->end_date->format('d M Y') }}</dd>
        <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge text-bg-info">{{ $tournament->status }}</span></dd>
        <dt class="col-sm-3">Kuota Tim</dt><dd class="col-sm-9">{{ $tournament->teams->count() }} / {{ $tournament->max_teams }}</dd>
        <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $tournament->description ?? '-' }}</dd>
    </dl>
</div></div>

<h2 class="h4">Tim Peserta ({{ $tournament->teams->count() }})</h2>
<div class="card mb-4"><div class="card-body">
    <form action="{{ route('tournaments.teams.store', $tournament) }}" method="POST" class="row g-2 mb-3">
        @csrf
        <div class="col-md-8">
            <select name="team_id" class="form-select" required>
                <option value="">-- Pilih Tim (game {{ $tournament->game }}) --</option>
                @foreach ($availableTeams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">+ Daftarkan Tim</button>
        </div>
    </form>
    <table class="table table-striped mb-0">
        <thead class="table-dark"><tr><th>Tim</th><th>Pemain</th><th></th></tr></thead>
        <tbody>
            @forelse ($tournament->teams as $team)
                <tr>
                    <td><a href="{{ route('teams.show', $team) }}">{{ $team->name }}</a></td>
                    <td>{{ $team->players->count() }} pemain</td>
                    <td>
                        <form action="{{ route('tournaments.teams.destroy', [$tournament, $team]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus {{ $team->name }} dari peserta?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus dari Peserta</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada tim peserta.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>

<h2 class="h4">Pertandingan ({{ $tournament->matches->count() }})</h2>
<div class="card"><div class="card-body p-0">
    <table class="table table-striped mb-0">
        <thead class="table-dark"><tr><th>Jadwal</th><th>Pertandingan</th><th>Skor</th><th>Babak</th><th>Status</th><th>Pemenang</th><th></th></tr></thead>
        <tbody>
            @forelse ($tournament->matches as $match)
                <tr>
                    <td>{{ $match->match_date->format('d M Y H:i') }}</td>
                    <td>{{ $match->teamA->name }} vs {{ $match->teamB->name }}</td>
                    <td><strong>{{ $match->score_a }} – {{ $match->score_b }}</strong></td>
                    <td>{{ $match->round }}</td>
                    <td><span class="badge text-bg-secondary">{{ $match->status }}</span></td>
                    <td>{{ $match->winner->name ?? '-' }}</td>
                    <td><a href="{{ route('matches.show', $match) }}" class="btn btn-sm btn-info">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pertandingan di turnamen ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
