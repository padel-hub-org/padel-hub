<script lang="ts" module>
    import App from "@/layouts/app.svelte";
    import EventLayout from "@/layouts/event-layout.svelte";
    export const layout = [App, EventLayout];
</script>

<script lang="ts">
    import type { Event } from "@/types/Event";
    import type { EventLeaderboardPlayer } from "@/types/EventLeaderboardPlayer";
    import Leaderboard from "@/components/leaderboard/leaderboard.svelte";

    interface Props {
        event: Event;
        title: string;
        players: EventLeaderboardPlayer[];
        anyTied: boolean;
    }

    const { players, anyTied }: Props = $props();
</script>

<svelte:head>
    <title>Leaderboard | Padel Hub</title>
</svelte:head>

<div class="page">
    <Leaderboard {players} {anyTied}></Leaderboard>
</div>
