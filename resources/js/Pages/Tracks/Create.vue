<template>
    <MusicLayout>
        <template #title>
            Créer une musique
        </template>

        <template #action>
            <Link
                :href="route('tracks.index')"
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

                <div class="mb-4">
                    <label class="label" for="image">
                        Image <span class="text-gray-500">(facultative : une photo aléatoire sinon)</span>
                    </label>
                    <input
                        id="image"
                        class="field cursor-pointer"
                        :class="{ '!border-red-500': form.errors.image }"
                        type="file"
                        @input="form.image = $event.target.files[0]"
                    >
                    <div class="mt-1 text-sm text-red-400">{{ form.errors.image }}</div>
                </div>

                <div class="mb-4">
                    <label class="label" for="music">
                        Musique
                    </label>
                    <input
                        id="music"
                        class="field cursor-pointer"
                        :class="{ '!border-red-500': form.errors.music }"
                        type="file"
                        @input="form.music = $event.target.files[0]"
                    >
                    <div class="mt-1 text-sm text-red-400">{{ form.errors.music }}</div>
                </div>

                <input
                    type="submit"
                    value="Créer la musique"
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
        data() {
            return {
                form: this.$inertia.form({
                    title: '',
                    artist: '',
                    image: null,
                    music: null,
                }),
            }
        },
        methods: {
            submit() {
                // this.$inertia.post(route('tracks.store'), this.form);
                this.form.post(route('tracks.store'));
            }
        }
    }
</script>
