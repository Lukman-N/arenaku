@extends('layouts.app')

@section('content')
<h1 class="mb-3">Tambah Pertandingan</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('matches.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="tournament_id" class="form-label">Turnamen *</label>
            <select name="tournament_id" id="tournament_id" class="form-select" required>
                <option value="">-- Pilih Turnamen --</option>
                @foreach ($tournaments as $tournament)
                    <option value="{{ $tournament->id }}" {{ old('tournament_id') == $tournament->id ? 'selected' : '' }}>{{ $tournament->name }} ({{ $tournament->game }})</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="team_a_id" class="form-label">Tim A *</label>
                <select name="team_a_id" id="team_a_id" class="form-select" required>
                    <option value="">-- Pilih Tim A --</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{ old('team_a_id') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="team_b_id" class="form-label">Tim B (harus beda dengan Tim A) *</label>
                <select name="team_b_id" id="team_b_id" class="form-select" required>
                    <option value="">-- Pilih Tim B --</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" {{ old('team_b_id') == $team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="match_date" class="form-label">Jadwal Pertandingan *</label>
            <input type="datetime-local" name="match_date" id="match_date" class="form-control" value="{{ old('match_date') }}" required>
        </div>
        <div class="mb-3">
            <label for="round" class="form-label">Babak *</label>
            <select name="round" id="round" class="form-select" required>
                @foreach (['Penyisihan', 'Perempat Final', 'Semifinal', 'Final'] as $round)
                    <option value="{{ $round }}" {{ old('round') === $round ? 'selected' : '' }}>{{ $round }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="score_a" class="form-label">Skor Tim A *</label>
                <input type="number" name="score_a" id="score_a" class="form-control" value="{{ old('score_a', 0) }}" min="0" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="score_b" class="form-label">Skor Tim B *</label>
                <input type="number" name="score_b" id="score_b" class="form-control" value="{{ old('score_b', 0) }}" min="0" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status *</label>
            <select name="status" id="status" class="form-select" required>
                @foreach (['terjadwal', 'berlangsung', 'selesai'] as $status)
                    <option value="{{ $status }}" {{ old('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <div class="form-text">Pemenang diisi otomatis dari skor tertinggi saat status diubah menjadi "selesai". Kalau skor seri, tidak ada pemenang.</div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('matches.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
