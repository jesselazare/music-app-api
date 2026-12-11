<template>
    <MusicLayout>
        <template #title>
            Musiques
        </template>

        <template #action>
            <div class="flex items-center gap-3">
            <input v-model="search" type="search" name="search" id="search" class="field !w-64" placeholder="Rechercher un titre, un artiste…">
            <Link
                v-if="$page.props.isAdmin"
                :href="route('tracks.create')"
                class="btn btn-primary"
            >
                Créer une musique
            </Link>
            </div>
        </template>

        <template #content>
            <div
                v-if="! $page.props.auth.user"
                class="glass mb-8 flex flex-col items-start justify-between gap-4 p-6 sm:flex-row sm:items-center"
            >
                <div>
                    <p class="text-lg font-semibold text-white">Crée ton compte gratuitement</p>
                    <p class="text-sm text-gray-400">Inscris-toi pour créer tes playlists et générer tes clés API.</p>
                </div>
                <div class="flex gap-3">
                    <Link :href="route('login')" class="btn btn-secondary">Connexion</Link>
                    <Link :href="route('register')" class="btn btn-primary">Inscription</Link>
                </div>
            </div>
            <TransitionGroup tag="div" name="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    :track="track"
                    @play="handlePlay"
                    :playing="currentTrack === track.uuid && isPlaying"
                />
            </TransitionGroup>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        props: {
            tracks: Array,
        },
        components: {
            MusicLayout,
            Track,
            Link,
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                search: '',
                isPlaying: false,
            }
        },
        computed: {
            filteredTracks() {
                return this.tracks.filter(track =>
                    track.title.toLowerCase().includes(this.search.toLowerCase())
                    || track.artist.toLowerCase().includes(this.search.toLowerCase())
                );
            }
        },
        methods: {
            handlePlay(track) {
                const link = '/storage/' + track.music;

                if(!this.currentTrack) {
                    this.audio = new Audio(link);
                    this.audio.play();
                } else if(this.currentTrack !== track.uuid) {
                    this.audio.pause();
                    this.audio.src = link;
                    this.audio.play();
                } else if(this.audio.paused) {
                    this.audio.play();
                } else {
                    this.audio.pause();
                }

                this.currentTrack = track.uuid;
                this.isPlaying = !this.audio.paused;
                this.audio.onended = () => { this.isPlaying = false; };
            }
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
            }
        }
    }
</script>
