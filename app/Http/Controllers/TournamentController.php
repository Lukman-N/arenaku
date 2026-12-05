<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index(Request $request)
    {
        $tournaments = Tournament::withCount(['teams', 'matches'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('game', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();

        return view('tournaments.index', compact('tournaments'));
    }

    public function create()
    {
        return view('tournaments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'game' => ['required', 'in:MLBB,Valorant,PUBG Mobile,Dota 2,EA FC 26'],
            'prize_pool' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:pendaftaran,berlangsung,selesai'],
            'max_teams' => ['required', 'integer', 'min:4', 'max:64'],
            'description' => ['nullable', 'string'],
        ]);

        Tournament::create($validated);

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil ditambahkan.');
    }

    public function show(Tournament $tournament)
    {
        $tournament->load(['teams.players', 'matches.teamA', 'matches.teamB', 'matches.winner']);
        $availableTeams = Team::where('game', $tournament->game)
            ->whereNotIn('id', $tournament->teams->pluck('id'))
            ->orderBy('name')->get();

        return view('tournaments.show', compact('tournament', 'availableTeams'));
    }

    public function edit(Tournament $tournament)
    {
        return view('tournaments.edit', compact('tournament'));
    }

    public function update(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'game' => ['required', 'in:MLBB,Valorant,PUBG Mobile,Dota 2,EA FC 26'],
            'prize_pool' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:pendaftaran,berlangsung,selesai'],
            'max_teams' => ['required', 'integer', 'min:4', 'max:64'],
            'description' => ['nullable', 'string'],
        ]);

        $tournament->update($validated);

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament)
    {
        $tournament->delete();

        return redirect()->route('tournaments.index')->with('success', 'Turnamen berhasil dihapus.');
    }

    /** Daftarkan satu tim sebagai peserta turnamen (pivot tournament_team). */
    public function addTeam(Request $request, Tournament $tournament)
    {
        $validated = $request->validate([
            'team_id' => ['required', 'exists:teams,id'],
        ]);

        $team = Team::findOrFail($validated['team_id']);

        if ($team->game !== $tournament->game) {
            return back()->with('error', 'Tim ' . $team->name . ' bermain ' . $team->game . ', sedangkan turnamen ini untuk ' . $tournament->game . '.');
        }

        if ($tournament->teams()->where('team_id', $team->id)->exists()) {
            return back()->with('error', 'Tim ' . $team->name . ' sudah terdaftar di turnamen ini.');
        }

        if ($tournament->teams()->count() >= $tournament->max_teams) {
            return back()->with('error', 'Kuota peserta turnamen sudah penuh (' . $tournament->max_teams . ' tim).');
        }

        $tournament->teams()->attach($team->id);

        return back()->with('success', 'Tim ' . $team->name . ' berhasil didaftarkan.');
    }

    /** Hapus satu tim dari daftar peserta turnamen. */
    public function removeTeam(Tournament $tournament, Team $team)
    {
        $tournament->teams()->detach($team->id);

        return back()->with('success', 'Tim ' . $team->name . ' dihapus dari peserta.');
    }
}
