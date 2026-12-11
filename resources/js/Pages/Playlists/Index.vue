<template>
    <MusicLayout>
        <template #title>
            Mes playlists
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="btn btn-primary"
            >
                Créer une playlist
            </Link>
        </template>

        <template #content>
            <section class="glass fade-up overflow-hidden">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Playlist</th>
                            <th>Musiques</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="playlist in playlists"
                            :key="playlist.uuid"
                        >
                            <td class="font-medium text-white">{{ playlist.title }}</td>
                            <td><span class="badge">{{ playlist.tracks_count }} musiques</span></td>
                            <td class="text-right">
                                <div class="inline-flex gap-2">
                                    <Link
                                        :href="route('playlists.edit', { playlist: playlist })"
                                        class="btn btn-secondary"
                                    >
                                        Modifier
                                    </Link>
                                    <Link
                                        :href="route('playlists.destroy', { playlist: playlist })"
                                        class="btn btn-danger"
                                        as="button"
                                        method="delete"
                                        preserve-scroll
                                    >
                                        Supprimer
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="! playlists.length">
                            <td colspan="3" class="py-10 text-center text-gray-400">Aucune playlist pour le moment.</td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        props: {
            playlists: Array,
        },
        components: {
            MusicLayout,
        },
    }
</script>
