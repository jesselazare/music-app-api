<template>
    <MusicLayout>
        <template #title>
            Modifier la track {{ track.title }}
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

                <div class="mb-4">
                    <label class="label" for="artist">
                        Artist
                    </label>
                    <input
                        id="artist"
                        v-model="form.artist"
                        class="field"
                        :class="{ '!border-red-500': form.errors.artist }"
                        type="text"
                        placeholder="Artiste"
                    >
                    <div class="mt-1 text-sm text-red-400">{{ form.errors.artist }}</div>
                </div>

                <input
                    type="submit"
                    value="Modifier la musique"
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
        name: 'Edit',
        components: {
            MusicLayout,
        },
        props: {
            track: Object,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: this.track.title,
                    artist: this.track.artist,
                })
            }
        },
        methods: {
            submit() {
                this.form.put(route('tracks.update', { track: this.track }));
            }
        }
    }
</script>
