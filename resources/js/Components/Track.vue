<template>
    <div
        class="track-card group glass cursor-pointer overflow-hidden"
        :class="{ 'is-playing': playing }"
        @click="play"
    >
        <div class="relative aspect-square overflow-hidden">
            <img
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                :src="'storage/' + track.image"
                :alt="track.title"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent" />
            <button
                type="button"
                class="btn btn-primary absolute bottom-3 right-3 !h-12 !w-12 !p-0 text-lg opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                :class="{ '!opacity-100': playing }"
                :aria-label="playing ? 'Pause' : 'Lecture'"
                @click.stop="play"
            >
                {{ playing ? '❚❚' : '▶' }}
            </button>
        </div>
        <div class="px-5 py-4">
            <div class="truncate text-lg font-semibold text-white">{{ track.title }}</div>
            <small class="text-sm text-gray-400">
                {{ track.artist }}
            </small>
            <p
                v-if="$page.props.isAdmin"
                class="mt-4 flex gap-2"
                @click.stop
            >
                <Link
                    :href="route('tracks.edit', { track: track })"
                    class="btn btn-secondary"
                >
                    Modifier
                </Link>
                <Link
                    :href="route('tracks.destroy', { track: track })"
                    class="btn btn-danger"
                    as="button"
                    method="delete"
                    preserve-scroll
                >
                    Supprimer
                </Link>
            </p>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'Track',
        emits: ['play'],
        props: {
            track: Object,
            playing: Boolean,
        },
        methods: {
            play() {
                this.$emit('play', this.track);
            }
        }
    }
</script>
