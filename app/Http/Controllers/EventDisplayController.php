<?php

namespace App\Http\Controllers;

use App\Enums\Result;
use App\Models\Event;
use App\Models\Game;
use App\Services\RatingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Inertia\Inertia;
use Inertia\Response;

class EventDisplayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Event $event): Response
    {
        RatingService::event($event)->ensureInitialRatings();

        $maxRound = (int) ($event->games()->max('round') ?? 1);

        /** @var Collection<int, Game> $games */
        $games = $event->games()
            ->where('round', $maxRound)
            ->with('players')
            ->orderBy('court')
            ->get();

        $players = $event->players()
            ->withCount([
                'games' => function (Builder $query) use ($event) {
                    $query->where('games.event_id', $event->id);
                },
                'games as games_won' => function (Builder $query) use ($event) {
                    $query->where('game_player.result', Result::Win)
                        ->where('games.event_id', $event->id);
                },
                'games as games_lost' => function (Builder $query) use ($event) {
                    $query->where('game_player.result', Result::Loss)
                        ->where('games.event_id', $event->id);
                },
                'games as games_tied' => function (Builder $query) use ($event) {
                    $query->where('game_player.result', Result::Tie)
                        ->where('games.event_id', $event->id);
                },
            ])
            ->orderByPivot('event_rating', 'desc')
            ->get();

        $anyTied = $players->contains(function ($player) {
            return ($player->games_tied ?? 0) > 0;
        });

        return Inertia::render('events/display/index', [
            'games' => $games,
            'playersSittingOut' => $event->players()
                ->whereDoesntHave('games', function ($query) use ($event, $maxRound) {
                    $query->where('event_id', $event->id)->where('round', $maxRound);
                })
                ->orderBy('name')
                ->get(),
            'event' => $event->load('courts'),
            'players' => $players,
            'anyTied' => $anyTied,
        ]);
        //
    }
}
