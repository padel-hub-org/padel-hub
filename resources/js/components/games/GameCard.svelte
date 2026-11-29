<script lang="ts">
    import type { Game } from "@/types/Game";
    import { slide } from "svelte/transition";
    import * as Card from "$lib/components/ui/card/index.js";
    import RegisterResultDialog from "./RegisterResultDialog.svelte";
    import type { Event } from "@/types/Event";
    import type { GamePlayer } from "@/types/GamePlayer";

    interface Props {
        readOnly?: boolean;
        game: Game;
        event: Event;
        getEventRatingChange?: (playerId: number) => number;
        showRatings?: boolean;
        courtName: string | null;
    }

    const {
        readOnly = false,
        game,
        event,
        getEventRatingChange,
        showRatings = false,
        courtName,
    }: Props = $props();

    let dialogOpen = $state(false);

    const team1 = $derived.by(() => {
        const player1 = game.players?.[0];
        const player2 = game.players?.find(
            (player) => player.id === game.players?.[0]?.pivot.partner_id,
        );

        if (!player1 || !player2) {
            throw new Error("One or more players were missing.");
        }

        return [player1, player2];
    });

    const team2 = $derived.by(() => {
        const player1Id = team1[0]?.id;
        const partnerId = team1[1]?.id;

        if (!game.players) {
            throw new Error("One or more players were missing.");
        }

        return game.players.filter(
            (player) => player.id !== player1Id && player.id !== partnerId,
        );
    });

    const isGamePlayed = $derived.by(() => {
        return (
            team1[0]?.pivot.points !== null && team2[0]?.pivot.points !== null
        );
    });

    const getEventRatingString = (player: GamePlayer) => {
        let ratingChange = getEventRatingChange?.(player.id);
        let ratingChangeString = ratingChange?.toString();

        if (ratingChange != null && ratingChange > 0) {
            ratingChangeString = `+${ratingChange}`;
        }

        const eventRating = player.pivot.previous_event_rating ?? 0;

        if (team1[0]?.pivot.points === null) {
            return eventRating.toString();
        }

        return `${eventRating} (${ratingChangeString})`;
    };
</script>

<div class="game" transition:slide={{ duration: 150 }}>
    <Card.Root onclick={() => (dialogOpen = !readOnly)}>
        <Card.Content class="game-card-content">
            <div class="game-content">
                {#each team1 as player, i (player.id)}
                    <p class={["player", "team0", `player${i}`]}>
                        <iconify-icon
                            class="player-icon"
                            icon="material-symbols:person-rounded"
                            width="1.5rem"
                            height="1.5rem"
                        ></iconify-icon>
                        {player.name}
                        {#if showRatings}
                            <span class="prev-rating">
                                {getEventRatingString(player)}
                            </span>
                        {/if}
                    </p>
                {/each}

                <div class="score">
                    {#if isGamePlayed}
                        <p>{team1[0]?.pivot.points}</p>
                        <p>-</p>
                        <p>{team2[0]?.pivot.points}</p>
                    {:else if courtName}
                        <p class="court-name">{courtName}</p>
                    {:else}
                        <iconify-icon
                            class="court-icon"
                            icon="ph:court-basketball-thin"
                            width="4rem"
                            height="4rem"
                        ></iconify-icon>
                    {/if}
                </div>

                {#each team2 as player, i (player.id)}
                    <p class={["player", "team1", `player${i}`]}>
                        {player.name}

                        <iconify-icon
                            class="player-icon"
                            icon="material-symbols:person-rounded"
                            width="1.5rem"
                            height="1.5rem"
                        ></iconify-icon>

                        {#if showRatings}
                            <span class="prev-rating">
                                {getEventRatingString(player)}
                            </span>
                        {/if}
                    </p>
                {/each}
            </div>
        </Card.Content>

        <RegisterResultDialog
            bind:isOpen={dialogOpen}
            maxPoints={event.game_points}
            eventId={event.id}
            gameId={game.id}
            teams={[team1, team2]}
        />
    </Card.Root>
</div>

<style>
    .game :global(.game-card-content) {
        padding-inline: 1rem;
    }

    .game-content {
        display: grid;
        width: 100%;
        grid-template-columns: 1fr auto 1fr;
        grid-template-areas:
            "team0Player0 score team1Player0"
            "team0Player1 score team1Player1";
        gap: 1rem;
        background-color: var(--card);
        border-radius: var(--radius);
    }

    .court-icon {
        color: var(--muted-foreground);
    }

    .team1 .player-icon {
        color: oklch(from var(--primary) 0.8 c h);
        align-self: center;
    }

    .team0 .player-icon {
        color: var(--secondary);
        align-self: center;
    }

    .team0 {
        display: grid;
        grid-template-columns: max-content auto;
        gap: 0.25rem;
        overflow: hidden;
        width: 100%;
        justify-self: start;
        align-self: center;

        .prev-rating {
            grid-column: 2;
        }
    }

    .team0.player0 {
        grid-area: team0Player0;
    }

    .team0.player1 {
        grid-area: team0Player1;
    }

    .team1 {
        display: grid;
        grid-template-columns: auto max-content;
        justify-content: end;
        gap: 0.25rem;
        overflow: hidden;
        width: 100%;
        text-align: right;
        align-items: center;
    }

    .team1.player0 {
        grid-area: team1Player0;
    }

    .team1.player1 {
        grid-area: team1Player1;
    }

    .player1 {
        align-self: end;
    }

    .score {
        grid-area: score;
        display: flex;
        align-self: center;
        gap: 0.5rem;
        font-size: var(--font-size-large);
    }

    .court-name {
        display: grid;
        justify-items: center;
        font-size: 3rem;
    }

    .prev-rating {
        color: #ccc;
    }
</style>
