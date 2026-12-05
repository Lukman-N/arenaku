<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = Team::withCount(['players', 'tournaments'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('game', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:teams,name'],
            'game' => ['required', 'in:MLBB,Valorant,PUBG Mobile,Dota 2,EA FC 26'],
            'coach' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'founded_year' => ['nullable', 'integer', 'min:2000', 'max:2026'],
        ]);

        Team::create($validated);

        return redirect()->route('teams.index')->with('success', 'Tim berhasil ditambahkan.');
    }

    public function show(Team $team)
    {
        $team->load(['players', 'tournaments', 'matchesAsTeamA', 'matchesAsTeamB']);

        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:teams,name,' . $team->id],
            'game' => ['required', 'in:MLBB,Valorant,PUBG Mobile,Dota 2,EA FC 26'],
            'coach' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'founded_year' => ['nullable', 'integer', 'min:2000', 'max:2026'],
        ]);

        $team->update($validated);

        return redirect()->route('teams.index')->with('success', 'Tim berhasil diperbarui.');
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Tim berhasil dihapus.');
    }
}
