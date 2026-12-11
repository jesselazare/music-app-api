<template>
    <MusicLayout>
        <template #title>
            Créer une playlist
        </template>

        <template #action>
            <Link
                :href="route('playlists.index')"
                class="btn btn-primary"
            >
                Retour
            </Link>
        </template>

        <template #content>
            <form class="glass fade-up max-w-2xl p-6" @submit.prevent="submit">
                <div class="mb-4">
                    <label class="label" for="title">
                        Titre
                    </label>
                    <input
                        id="title"
                        v-model="form.title"
                        class="field"
                        :class="{ '!border-red-500': form.errors.title }"
                        type="text"
                        placeholder="Title"
                        required
                    >
                    <div class="mt-1 text-sm text-red-400">{{ form.errors.title }}</div>
                </div>

                <ul>
                    <li
                        v-for="track in tracks"
                        :key="track.uuid"
                        class="mb-1 flex items-center rounded-lg px-3 py-2 transition-colors hover:bg-electric/10"
                    >
                        <input
                            :id="track.uuid"
                            v-model="form.tracks"
                            type="checkbox"
                            name="tracks"
                            class="mr-3"
                            :value="track.uuid"
                        >
                        <label
                            class="cursor-pointer text-sm font-medium text-gray-100"
                            :for="track.uuid"
                        >
                            {{ track.title }}
                        </label>
                    </li>
                </ul>

                <input
                    type="submit"
                    value="Créer la playlist"
                    class="btn btn-primary"
                    :disabled="form.processing"
                >
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Create',
        components: {
            MusicLayout,
        },
        props: {
            tracks: Array,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: '',
                    tracks: [],
                }),
            }
        },
        methods: {
            submit() {
                this.form.post(route('playlists.store'));
            }
        }
    }
</script>
