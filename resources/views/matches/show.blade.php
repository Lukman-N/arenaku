@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $match->teamA->name }} vs {{ $match->teamB->name }}</h1>
    <div>
        <a href="{{ route('matches.edit', $match) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('matches.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card"><div class="card-body text-center">
    <p class="text-muted mb-1">{{ $match->tournament->name }} • {{ $match->round }}</p>
    <h2 class="display-5 fw-bold">{{ $match->score_a }} – {{ $match->score_b }}</h2>
    <p class="mb-1"><span class="badge text-bg-secondary">{{ $match->status }}</span></p>
    <p class="text-muted">{{ $match->match_date->format('d M Y H:i') }}</p>
    <p class="mb-0">Pemenang: <strong>{{ $match->winner->name ?? 'Belum ada / Seri' }}</strong></p>
</div></div>
@endsection
