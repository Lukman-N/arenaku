<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalTeams' => Team::count(),
            'totalPlayers' => Player::count(),
            'totalTournaments' => Tournament::count(),
            'totalMatches' => GameMatch::count(),
            'latestMatches' => GameMatch::with(['tournament', 'teamA', 'teamB', 'winner'])
                ->latest()->take(5)->get(),
            'activeTournaments' => Tournament::whereIn('status', ['pendaftaran', 'berlangsung'])
                ->latest()->take(5)->get(),
        ]);
    }
}
