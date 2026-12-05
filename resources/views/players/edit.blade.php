@extends('layouts.app')

@section('content')
<h1 class="mb-3">Edit Pemain: {{ $player->ign }}</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('players.update', $player) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="team_id" class="form-label">Tim *</label>
            <select name="team_id" id="team_id" class="form-select" required>
                @foreach ($teams as $team)
                    <option value="{{ $team->id }}" {{ old('team_id', $player->team_id) == $team->id ? 'selected' : '' }}>{{ $team->name }} ({{ $team->game }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Asli *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $player->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="ign" class="form-label">IGN (nama di game, harus unik) *</label>
            <input type="text" name="ign" id="ign" class="form-control" value="{{ old('ign', $player->ign) }}" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role *</label>
            <input type="text" name="role" id="role" class="form-control" value="{{ old('role', $player->role) }}" required>
        </div>
        <div class="mb-3">
            <label for="age" class="form-label">Umur (13–45 tahun) *</label>
            <input type="number" name="age" id="age" class="form-control" value="{{ old('age', $player->age) }}" min="13" max="45" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('players.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
