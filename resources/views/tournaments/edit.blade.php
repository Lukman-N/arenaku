@extends('layouts.app')

@section('content')
<h1 class="mb-3">Edit Turnamen: {{ $tournament->name }}</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('tournaments.update', $tournament) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Turnamen *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $tournament->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="game" class="form-label">Game *</label>
            <select name="game" id="game" class="form-select" required>
                @foreach (['MLBB', 'Valorant', 'PUBG Mobile', 'Dota 2', 'EA FC 26'] as $game)
                    <option value="{{ $game }}" {{ old('game', $tournament->game) === $game ? 'selected' : '' }}>{{ $game }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="prize_pool" class="form-label">Total Hadiah (Rp) *</label>
            <input type="number" name="prize_pool" id="prize_pool" class="form-control" value="{{ old('prize_pool', $tournament->prize_pool) }}" min="0" step="0.01" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Tanggal Mulai *</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', $tournament->start_date->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="end_date" class="form-label">Tanggal Selesai *</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date', $tournament->end_date->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status *</label>
            <select name="status" id="status" class="form-select" required>
                @foreach (['pendaftaran', 'berlangsung', 'selesai'] as $status)
                    <option value="{{ $status }}" {{ old('status', $tournament->status) === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="max_teams" class="form-label">Maksimal Tim (4–64) *</label>
            <input type="number" name="max_teams" id="max_teams" class="form-control" value="{{ old('max_teams', $tournament->max_teams) }}" min="4" max="64" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $tournament->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('tournaments.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
