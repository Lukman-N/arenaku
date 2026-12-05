<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $players = Player::with('team')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('ign', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();

        return view('players.index', compact('players'));
    }

    public function create()
    {
        $teams = Team::orderBy('name')->get();

        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => ['required', 'exists:teams,id'],
            'name' => ['required', 'string', 'max:255'],
            'ign' => ['required', 'string', 'max:255', 'unique:players,ign'],
            'role' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:13', 'max:45'],
        ]);

        Player::create($validated);

        return redirect()->route('players.index')->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function show(Player $player)
    {
        $player->load('team');

        return view('players.show', compact('player'));
    }

    public function edit(Player $player)
    {
        $teams = Team::orderBy('name')->get();

        return view('players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'team_id' => ['required', 'exists:teams,id'],
            'name' => ['required', 'string', 'max:255'],
            'ign' => ['required', 'string', 'max:255', 'unique:players,ign,' . $player->id],
            'role' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:13', 'max:45'],
        ]);

        $player->update($validated);

        return redirect()->route('players.index')->with('success', 'Pemain berhasil diperbarui.');
    }

    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()->route('players.index')->with('success', 'Pemain berhasil dihapus.');
    }
}
