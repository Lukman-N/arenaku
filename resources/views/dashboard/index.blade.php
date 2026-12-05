@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-bg-primary"><div class="card-body">
            <h5 class="card-title">Tim</h5><p class="card-text display-6">{{ $totalTeams }}</p>
            <a href="{{ route('teams.index') }}" class="text-white">Lihat Tim →</a>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-success"><div class="card-body">
            <h5 class="card-title">Pemain</h5><p class="card-text display-6">{{ $totalPlayers }}</p>
            <a href="{{ route('players.index') }}" class="text-white">Lihat Pemain →</a>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-warning"><div class="card-body">
            <h5 class="card-title">Turnamen</h5><p class="card-text display-6">{{ $totalTournaments }}</p>
            <a href="{{ route('tournaments.index') }}" class="text-white">Lihat Turnamen →</a>
        </div></div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-bg-danger"><div class="card-body">
            <h5 class="card-title">Pertandingan</h5><p class="card-text display-6">{{ $totalMatches }}</p>
            <a href="{{ route('matches.index') }}" class="text-white">Lihat Pertandingan →</a>
        </div></div>
    </div>
</div>

<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header fw-bold">5 Pertandingan Terbaru</div>
            <div class="card-body">
                @forelse ($latestMatches as $match)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $match->teamA->name }} <strong>{{ $match->score_a }} – {{ $match->score_b }}</strong> {{ $match->teamB->name }}</span>
                        <span class="badge text-bg-secondary">{{ $match->status }}</span>
                    </div>
                    <small class="text-muted">{{ $match->tournament->name }} • {{ $match->round }} • {{ $match->match_date->format('d M Y H:i') }}</small>
                @empty
                    <p class="text-muted mb-0">Belum ada pertandingan.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header fw-bold">Turnamen Aktif</div>
            <div class="card-body">
                @forelse ($activeTournaments as $tournament)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <a href="{{ route('tournaments.show', $tournament) }}">{{ $tournament->name }}</a>
                        <span class="badge text-bg-info">{{ $tournament->status }}</span>
                    </div>
                    <small class="text-muted">{{ $tournament->game }} • {{ $tournament->start_date->format('d M Y') }} – {{ $tournament->end_date->format('d M Y') }}</small>
                @empty
                    <p class="text-muted mb-0">Belum ada turnamen aktif.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
