<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $matches = GameMatch::with(['tournament', 'teamA', 'teamB', 'winner'])
            ->when($request->search, function ($query, $search) {
                $query->where('round', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('tournament', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            })
            ->latest('match_date')->paginate(10)->withQueryString();

        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        return view('matches.create', [
            'tournaments' => Tournament::orderBy('name')->get(),
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateMatch($request);
        $validated['winner_team_id'] = $this->resolveWinner($validated);

        GameMatch::create($validated);

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil ditambahkan.');
    }

    public function show(GameMatch $match)
    {
        $match->load(['tournament', 'teamA', 'teamB', 'winner']);

        return view('matches.show', compact('match'));
    }

    public function edit(GameMatch $match)
    {
        return view('matches.edit', [
            'match' => $match,
            'tournaments' => Tournament::orderBy('name')->get(),
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, GameMatch $match)
    {
        $validated = $this->validateMatch($request);
        $validated['winner_team_id'] = $this->resolveWinner($validated);

        $match->update($validated);

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil diperbarui.');
    }

    public function destroy(GameMatch $match)
    {
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Pertandingan berhasil dihapus.');
    }

    private function validateMatch(Request $request): array
    {
        return $request->validate([
            'tournament_id' => ['required', 'exists:tournaments,id'],
            'team_a_id' => ['required', 'exists:teams,id'],
            'team_b_id' => ['required', 'exists:teams,id', 'different:team_a_id'],
            'match_date' => ['required', 'date'],
            'round' => ['required', 'in:Penyisihan,Perempat Final,Semifinal,Final'],
            'score_a' => ['required', 'integer', 'min:0'],
            'score_b' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:terjadwal,berlangsung,selesai'],
        ]);
    }

    /**
     * Pemenang diisi otomatis dari skor tertinggi HANYA saat status selesai.
     * Kalau skor seri, pemenang tetap null (tidak ada pemenang).
     * Kalau belum selesai, pemenang juga null.
     */
    private function resolveWinner(array $validated): ?int
    {
        if ($validated['status'] !== 'selesai') {
            return null;
        }

        if ($validated['score_a'] > $validated['score_b']) {
            return $validated['team_a_id'];
        }

        if ($validated['score_b'] > $validated['score_a']) {
            return $validated['team_b_id'];
        }

        return null;
    }
}
