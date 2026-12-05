@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $player->ign }}</h1>
    <div>
        <a href="{{ route('players.edit', $player) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('players.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Nama Asli</dt><dd class="col-sm-9">{{ $player->name }}</dd>
        <dt class="col-sm-3">IGN</dt><dd class="col-sm-9">{{ $player->ign }}</dd>
        <dt class="col-sm-3">Tim</dt>
        <dd class="col-sm-9"><a href="{{ route('teams.show', $player->team) }}">{{ $player->team->name }}</a> ({{ $player->team->game }})</dd>
        <dt class="col-sm-3">Role</dt><dd class="col-sm-9">{{ $player->role }}</dd>
        <dt class="col-sm-3">Umur</dt><dd class="col-sm-9">{{ $player->age }} tahun</dd>
    </dl>
</div></div>
@endsection
