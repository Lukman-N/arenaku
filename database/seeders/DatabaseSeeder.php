<?php

namespace Database\Seeders;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo untuk login.
        User::firstOrCreate(
            ['email' => 'admin@arena.id'],
            ['name' => 'Admin Arena', 'password' => Hash::make('password123')]
        );

        $teamsData = [
            ['name' => 'RRQ Hoshi', 'game' => 'MLBB', 'coach' => 'Arcadia', 'city' => 'Jakarta', 'founded_year' => 2013],
            ['name' => 'ONIC Esports', 'game' => 'MLBB', 'coach' => 'Adi', 'city' => 'Jakarta', 'founded_year' => 2018],
            ['name' => 'EVOS Glory', 'game' => 'MLBB', 'coach' => 'Age', 'city' => 'Jakarta', 'founded_year' => 2016],
            ['name' => 'Alter Ego', 'game' => 'MLBB', 'coach' => 'Caesius', 'city' => 'Jakarta', 'founded_year' => 2017],
            ['name' => 'Bigetron Alpha', 'game' => 'Valorant', 'coach' => 'Wronski', 'city' => 'Jakarta', 'founded_year' => 2017],
            ['name' => 'Dewa United', 'game' => 'Valorant', 'coach' => 'Bali', 'city' => 'Tangerang', 'founded_year' => 2020],
        ];

        $playersData = [
            'RRQ Hoshi' => [
                ['name' => 'Albert Neilsen Iskandar', 'ign' => 'Alberttt', 'role' => 'Jungler', 'age' => 20],
                ['name' => 'Hajirin Akmad', 'ign' => 'R7', 'role' => 'EXP Laner', 'age' => 24],
                ['name' => 'Calvin Winata', 'ign' => 'Vyn', 'role' => 'Roamer', 'age' => 23],
            ],
            'ONIC Esports' => [
                ['name' => 'Kairi Rayosdelsol', 'ign' => 'Kairi', 'role' => 'Jungler', 'age' => 21],
                ['name' => 'Calvin', 'ign' => 'CW', 'role' => 'Gold Laner', 'age' => 22],
                ['name' => 'Nicky Fernando', 'ign' => 'Kiboy', 'role' => 'Roamer', 'age' => 22],
            ],
            'EVOS Glory' => [
                ['name' => 'I Gusti Made Indra Dwipayana', 'ign' => 'Anavel', 'role' => 'Jungler', 'age' => 19],
                ['name' => 'Jonny', 'ign' => 'Sutsujin', 'role' => 'Mid Laner', 'age' => 21],
                ['name' => 'Rachmad', 'ign' => 'DreamS', 'role' => 'Roamer', 'age' => 22],
            ],
            'Alter Ego' => [
                ['name' => 'Eldin Rahadian', 'ign' => 'Celiboy', 'role' => 'Jungler', 'age' => 24],
                ['name' => 'Muhammad Fikri', 'ign' => 'Udil', 'role' => 'Mid Laner', 'age' => 25],
                ['name' => 'Rafly', 'ign' => 'Rasy', 'role' => 'Roamer', 'age' => 22],
            ],
            'Bigetron Alpha' => [
                ['name' => 'Oliver Budi', 'ign' => 'BerserX', 'role' => 'Duelist', 'age' => 21],
                ['name' => 'Fikri', 'ign' => 'Frostmind', 'role' => 'Initiator', 'age' => 20],
                ['name' => 'Kevin', 'ign' => 'Sayoo', 'role' => 'Sentinel', 'age' => 22],
            ],
            'Dewa United' => [
                ['name' => 'Rizky', 'ign' => 'Nexa', 'role' => 'Duelist', 'age' => 20],
                ['name' => 'Fajar', 'ign' => 'Fayde', 'role' => 'Controller', 'age' => 21],
                ['name' => 'Dimas', 'ign' => 'Severine', 'role' => 'Initiator', 'age' => 19],
            ],
        ];

        $teams = [];
        foreach ($teamsData as $data) {
            $team = Team::firstOrCreate(['name' => $data['name']], $data);
            $teams[$data['name']] = $team;

            foreach ($playersData[$data['name']] as $player) {
                Player::firstOrCreate(
                    ['ign' => $player['ign']],
                    array_merge($player, ['team_id' => $team->id])
                );
            }
        }

        $tournamentsData = [
            [
                'name' => 'ArenaKu Cup MLBB 2026', 'game' => 'MLBB',
                'prize_pool' => 25000000, 'start_date' => '2026-12-10', 'end_date' => '2026-12-20',
                'status' => 'pendaftaran', 'max_teams' => 16,
                'description' => 'Turnamen MLBB antar kampus se-Bandung, format single elimination.',
                'participants' => ['RRQ Hoshi', 'ONIC Esports', 'EVOS Glory', 'Alter Ego'],
            ],
            [
                'name' => 'Valorant Campus Clash', 'game' => 'Valorant',
                'prize_pool' => 15000000, 'start_date' => '2026-12-05', 'end_date' => '2026-12-12',
                'status' => 'berlangsung', 'max_teams' => 8,
                'description' => 'Turnamen Valorant kampus, babak penyisihan best of 1.',
                'participants' => ['Bigetron Alpha', 'Dewa United'],
            ],
            [
                'name' => 'PUBG Mobile Showdown', 'game' => 'PUBG Mobile',
                'prize_pool' => 10000000, 'start_date' => '2026-11-01', 'end_date' => '2026-11-15',
                'status' => 'selesai', 'max_teams' => 16,
                'description' => 'Turnamen PUBG Mobile yang sudah selesai, 4 ronde per hari.',
                'participants' => ['RRQ Hoshi', 'ONIC Esports'],
            ],
        ];

        $tournaments = [];
        foreach ($tournamentsData as $data) {
            $participants = $data['participants'];
            unset($data['participants']);

            $tournament = Tournament::firstOrCreate(['name' => $data['name']], $data);
            $tournaments[$data['name']] = $tournament;

            foreach ($participants as $teamName) {
                $tournament->teams()->syncWithoutDetaching([$teams[$teamName]->id]);
            }
        }

        // 6 pertandingan dengan skor + pemenang.
        $matchesData = [
            ['tournament' => 'ArenaKu Cup MLBB 2026', 'a' => 'RRQ Hoshi', 'b' => 'ONIC Esports',
             'date' => '2026-12-10 15:00:00', 'round' => 'Penyisihan', 'sa' => 2, 'sb' => 1, 'status' => 'selesai'],
            ['tournament' => 'ArenaKu Cup MLBB 2026', 'a' => 'EVOS Glory', 'b' => 'Alter Ego',
             'date' => '2026-12-10 17:00:00', 'round' => 'Penyisihan', 'sa' => 0, 'sb' => 2, 'status' => 'selesai'],
            ['tournament' => 'ArenaKu Cup MLBB 2026', 'a' => 'RRQ Hoshi', 'b' => 'Alter Ego',
             'date' => '2026-12-12 15:00:00', 'round' => 'Semifinal', 'sa' => 0, 'sb' => 0, 'status' => 'terjadwal'],
            ['tournament' => 'Valorant Campus Clash', 'a' => 'Bigetron Alpha', 'b' => 'Dewa United',
             'date' => '2026-12-05 14:00:00', 'round' => 'Penyisihan', 'sa' => 13, 'sb' => 9, 'status' => 'selesai'],
            ['tournament' => 'Valorant Campus Clash', 'a' => 'Dewa United', 'b' => 'Bigetron Alpha',
             'date' => '2026-12-07 14:00:00', 'round' => 'Semifinal', 'sa' => 0, 'sb' => 0, 'status' => 'terjadwal'],
            ['tournament' => 'PUBG Mobile Showdown', 'a' => 'RRQ Hoshi', 'b' => 'ONIC Esports',
             'date' => '2026-11-10 13:00:00', 'round' => 'Final', 'sa' => 3, 'sb' => 3, 'status' => 'selesai'],
        ];

        foreach ($matchesData as $m) {
            $winnerId = null;
            if ($m['status'] === 'selesai' && $m['sa'] !== $m['sb']) {
                $winnerId = $m['sa'] > $m['sb']
                    ? $teams[$m['a']]->id
                    : $teams[$m['b']]->id;
            }

            GameMatch::firstOrCreate(
                [
                    'tournament_id' => $tournaments[$m['tournament']]->id,
                    'team_a_id' => $teams[$m['a']]->id,
                    'team_b_id' => $teams[$m['b']]->id,
                    'match_date' => $m['date'],
                ],
                [
                    'round' => $m['round'], 'score_a' => $m['sa'], 'score_b' => $m['sb'],
                    'winner_team_id' => $winnerId, 'status' => $m['status'],
                ]
            );
        }
    }
}
