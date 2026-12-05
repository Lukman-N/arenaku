@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $team->name }}</h1>
    <div>
        <a href="{{ route('teams.edit', $team) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('teams.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card mb-4"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Game</dt><dd class="col-sm-9">{{ $team->game }}</dd>
        <dt class="col-sm-3">Coach</dt><dd class="col-sm-9">{{ $team->coach ?? '-' }}</dd>
        <dt class="col-sm-3">Kota</dt><dd class="col-sm-9">{{ $team->city ?? '-' }}</dd>
        <dt class="col-sm-3">Tahun Berdiri</dt><dd class="col-sm-9">{{ $team->founded_year ?? '-' }}</dd>
        <dt class="col-sm-3">Turnamen Diikuti</dt>
        <dd class="col-sm-9">
            @forelse ($team->tournaments as $tournament)
                <a href="{{ route('tournaments.show', $tournament) }}">{{ $tournament->name }}</a>{{ !$loop->last ? ', ' : '' }}
            @empty
                -
            @endforelse
        </dd>
    </dl>
</div></div>

<h2 class="h4">Daftar Pemain ({{ $team->players->count() }})</h2>
<div class="card"><div class="card-body p-0">
    <table class="table table-striped mb-0">
        <thead class="table-dark"><tr><th>Nama</th><th>IGN</th><th>Role</th><th>Umur</th><th></th></tr></thead>
        <tbody>
            @forelse ($team->players as $player)
                <tr>
                    <td>{{ $player->name }}</td>
                    <td>{{ $player->ign }}</td>
                    <td>{{ $player->role }}</td>
                    <td>{{ $player->age }} tahun</td>
                    <td><a href="{{ route('players.show', $player) }}" class="btn btn-sm btn-info">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pemain di tim ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
