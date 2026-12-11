<script setup>
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    apiKeys: Array,
    newKey: Object,
})

const createForm = useForm({ name: '' })
const editing = ref(null)
const editForm = useForm({ name: '' })
const copied = ref(false)

function createKey() {
    createForm.post(route('api-keys.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    })
}

function startEdit(apiKey) {
    editing.value = apiKey.uuid
    editForm.name = apiKey.name
    editForm.clearErrors()
}

function updateKey(apiKey) {
    editForm.put(route('api-keys.update', apiKey.uuid), {
        preserveScroll: true,
        onSuccess: () => (editing.value = null),
    })
}

function destroyKey(apiKey) {
    if (!confirm(`Supprimer la clé « ${apiKey.name} » ? Les scripts qui l'utilisent ne fonctionneront plus.`)) return
    router.delete(route('api-keys.destroy', apiKey.uuid), { preserveScroll: true })
}

async function copyKey() {
    await navigator.clipboard.writeText(props.newKey.key)
    copied.value = true
    setTimeout(() => (copied.value = false), 2000)
}

const formatDate = (date) => new Date(date).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' })
</script>

<template>
    <AppLayout title="Clés API">
        <template #header>
            <h2 class="font-semibold text-xl text-white leading-tight">Clés API</h2>
        </template>

        <div class="py-10 bg-black min-h-screen">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

                <!-- Clé fraîchement créée : affichée une seule fois -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                >
                    <div v-if="newKey" class="rounded-2xl border border-[#0af]/40 bg-[#0af]/10 p-6 shadow-[0_0_30px_rgba(0,170,255,0.25)] backdrop-blur">
                        <p class="text-sm text-[#7fd4ff]">
                            Clé « {{ newKey.name }} » créée. Copiez-la maintenant : elle ne sera plus jamais affichée.
                        </p>
                        <div class="mt-3 flex flex-col sm:flex-row gap-3">
                            <code class="flex-1 truncate rounded-xl bg-black/60 px-4 py-3 font-mono text-sm text-white border border-white/10">{{ newKey.key }}</code>
                            <button type="button" @click="copyKey"
                                class="rounded-xl bg-[#0af]/20 px-5 py-3 text-sm font-medium text-[#0af] border border-[#0af]/40 backdrop-blur transition hover:bg-[#0af]/35 hover:text-white active:scale-95">
                                {{ copied ? 'Copiée ✓' : 'Copier' }}
                            </button>
                        </div>
                    </div>
                </Transition>

                <!-- Création -->
                <form @submit.prevent="createKey" class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur">
                    <label for="name" class="block text-sm font-medium text-gray-300">Nom de la nouvelle clé</label>
                    <div class="mt-2 flex flex-col sm:flex-row gap-3">
                        <input id="name" v-model="createForm.name" type="text" required maxlength="255" placeholder="ex. Script de synchro"
                            class="flex-1 rounded-xl border border-white/10 bg-black/60 px-4 py-3 text-white placeholder-gray-500 focus:border-[#0af] focus:ring-[#0af]" />
                        <button type="submit" :disabled="createForm.processing"
                            class="rounded-xl bg-[#0af]/80 px-5 py-3 text-sm font-semibold text-black backdrop-blur transition hover:bg-[#0af] hover:shadow-[0_0_20px_rgba(0,170,255,0.6)] active:scale-95 disabled:opacity-50">
                            Générer une clé
                        </button>
                    </div>
                    <p v-if="createForm.errors.name" class="mt-2 text-sm text-red-400">{{ createForm.errors.name }}</p>
                </form>

                <!-- Liste -->
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] backdrop-blur overflow-hidden">
                    <p v-if="!apiKeys.length" class="p-6 text-center text-gray-500">Aucune clé API pour le moment.</p>

                    <TransitionGroup tag="ul" class="divide-y divide-white/5"
                        enter-active-class="transition duration-300" enter-from-class="opacity-0"
                        leave-active-class="transition duration-200" leave-to-class="opacity-0">
                        <li v-for="apiKey in apiKeys" :key="apiKey.uuid" class="flex flex-col sm:flex-row sm:items-center gap-3 p-4 transition hover:bg-[#0af]/5">
                            <div class="flex-1 min-w-0">
                                <form v-if="editing === apiKey.uuid" @submit.prevent="updateKey(apiKey)" class="flex gap-2">
                                    <input v-model="editForm.name" type="text" required maxlength="255" autofocus
                                        class="flex-1 rounded-lg border border-[#0af]/50 bg-black/60 px-3 py-2 text-white focus:border-[#0af] focus:ring-[#0af]" />
                                    <button type="submit" class="rounded-lg bg-[#0af]/80 px-3 py-2 text-sm font-semibold text-black transition hover:bg-[#0af]">OK</button>
                                    <button type="button" @click="editing = null" class="rounded-lg bg-white/10 px-3 py-2 text-sm text-gray-300 transition hover:bg-white/20">Annuler</button>
                                </form>
                                <template v-else>
                                    <p class="truncate font-medium text-white">{{ apiKey.name }}</p>
                                    <p class="text-xs text-gray-500">Créée le {{ formatDate(apiKey.created_at) }} · mk_••••••••</p>
                                </template>
                                <p v-if="editing === apiKey.uuid && editForm.errors.name" class="mt-1 text-sm text-red-400">{{ editForm.errors.name }}</p>
                            </div>
                            <div v-if="editing !== apiKey.uuid" class="flex gap-2">
                                <button type="button" @click="startEdit(apiKey)"
                                    class="rounded-lg bg-white/10 px-3 py-2 text-sm text-gray-200 border border-white/10 backdrop-blur transition hover:bg-[#0af]/20 hover:text-[#0af]">Renommer</button>
                                <button type="button" @click.stop="destroyKey(apiKey)"
                                    class="rounded-lg bg-red-500/10 px-3 py-2 text-sm text-red-400 border border-red-500/20 backdrop-blur transition hover:bg-red-500/25">Supprimer</button>
                            </div>
                        </li>
                    </TransitionGroup>
                </div>

                <!-- Aide -->
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 text-sm text-gray-400">
                    <p class="mb-2 text-gray-300">Utiliser une clé :</p>
                    <code class="block overflow-x-auto rounded-xl bg-black/60 p-4 font-mono text-[#7fd4ff]">curl -H "x-api-key: VOTRE_CLE" {{ route('api.playlists.index') }}</code>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
