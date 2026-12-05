@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Daftar Pemain</h1>
    <a href="{{ route('players.create') }}" class="btn btn-primary">+ Tambah Pemain</a>
</div>

<form action="{{ route('players.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama, IGN, atau role..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr><th>Nama</th><th>IGN</th><th>Tim</th><th>Role</th><th>Umur</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($players as $player)
                    <tr>
                        <td>{{ $player->name }}</td>
                        <td>{{ $player->ign }}</td>
                        <td>{{ $player->team->name }}</td>
                        <td>{{ $player->role }}</td>
                        <td>{{ $player->age }} tahun</td>
                        <td>
                            <a href="{{ route('players.show', $player) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('players.edit', $player) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('players.destroy', $player) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pemain {{ $player->ign }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pemain.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $players->links() }}</div>
@endsection
