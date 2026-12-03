<script lang="ts" module>
    export const layout = [];
</script>

<script lang="ts">
    import GameCard from "@/components/games/GameCard.svelte";
    import type { Event } from "@/types/Event";
    import type { Game } from "@/types/Game";
    import type { EventLeaderboardPlayer } from "@/types/EventLeaderboardPlayer";
    import type { Player } from "@/types/Player";
    import { onDestroy } from "svelte";
    import Leaderboard from "@/components/leaderboard/leaderboard.svelte";
    import { usePoll } from "@inertiajs/svelte";

    usePoll(2000);

    interface Props {
        games: Game[];
        playersSittingOut: Player[];
        event: Event;
        players: EventLeaderboardPlayer[];
        anyTied: boolean;
    }

    // Set up our MediaQueryList
    const prefersDarkMode = window.matchMedia("(prefers-color-scheme: dark)");

    // Update the store if OS preference changes
    const updateThemeOnChange = (e: MediaQueryListEvent) => {
        document.body.classList.toggle("dark", e.matches);
    };

    // Initial check
    if (prefersDarkMode.matches) {
        document.body.classList.add("dark");
    }

    prefersDarkMode.addEventListener("change", updateThemeOnChange);

    // Clean up if this component is destroyed
    onDestroy(() =>
        prefersDarkMode.removeEventListener("change", updateThemeOnChange),
    );

    const { games, playersSittingOut, event, players, anyTied }: Props =
        $props();
</script>

<svelte:head>
    <title>Big screen display | Padel Hub</title>
</svelte:head>
<div class="page no-max-width">
    <div>
        <div class="games">
            {#if games.length === 0}
                <p>No games yet</p>
            {/if}

            {#each games as game, index (game.id)}
                <GameCard
                    readOnly
                    {game}
                    {event}
                    courtName={event?.courts?.[index]?.name ?? null}
                />
            {/each}
        </div>

        {#if playersSittingOut.length > 0 && games.length > 0}
            <div class="sitting-out">
                <iconify-icon
                    class="icon"
                    icon="fa6-solid:hourglass-half"
                    width="1.5rem"
                    height="1.5rem"
                ></iconify-icon>

                <div class="players">
                    {#each playersSittingOut as player (player.id)}
                        <p>{player.name}</p>
                    {/each}
                </div>
            </div>
        {/if}
    </div>
    <div class="leaderboard">
        <Leaderboard {players} {anyTied}></Leaderboard>
    </div>
</div>

<style>
    .games {
        display: grid;
        gap: 1rem;
        margin-bottom: 2rem;
        margin-top: 2.4rem;
    }
    .page {
        display: grid;
        gap: 1rem;
        padding: 1rem;
        @media (width > 768px) {
            grid-template-columns: 1fr 2fr;
        }
    }

    .page:has(.sitting-out) .games {
        margin-bottom: 1rem;
    }

    .sitting-out {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 0.5rem;
        align-items: center;
        padding-inline: 1rem;
        margin-bottom: 2rem;
        color: var(--muted-foreground);

        & .icon {
            align-self: center;
        }

        & .players {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
    }

    @media (min-width: 768px) {
        .leaderboard {
            max-height: calc(100vh - 2rem);
            column-count: 2;
            column-gap: 2rem;
            overflow-y: auto;
        }
    }

    .players p:not(:last-child)::after {
        content: ",";
    }
</style>
