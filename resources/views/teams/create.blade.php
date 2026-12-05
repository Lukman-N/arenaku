@extends('layouts.app')

@section('content')
<h1 class="mb-3">Tambah Tim</h1>
<div class="card"><div class="card-body">
    <form action="{{ route('teams.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Tim *</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label for="game" class="form-label">Game *</label>
            <select name="game" id="game" class="form-select" required>
                <option value="">-- Pilih Game --</option>
                @foreach (['MLBB', 'Valorant', 'PUBG Mobile', 'Dota 2', 'EA FC 26'] as $game)
                    <option value="{{ $game }}" {{ old('game') === $game ? 'selected' : '' }}>{{ $game }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="coach" class="form-label">Coach</label>
            <input type="text" name="coach" id="coach" class="form-control" value="{{ old('coach') }}">
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">Kota</label>
            <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
        </div>
        <div class="mb-3">
            <label for="founded_year" class="form-label">Tahun Berdiri (2000–2026)</label>
            <input type="number" name="founded_year" id="founded_year" class="form-control" value="{{ old('founded_year') }}" min="2000" max="2026">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('teams.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
