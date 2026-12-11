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
            <h2 class="gradient-text text-2xl font-extrabold leading-tight">Clés API</h2>
        </template>

        <div class="py-10">
            <div class="mx-auto max-w-4xl space-y-8 px-4 sm:px-6 lg:px-8">

                <!-- Clé fraîchement créée : affichée une seule fois -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                >
                    <div v-if="newKey" class="glass p-6" style="box-shadow: var(--glow)">
                        <p class="text-sm text-electric-cyan">
                            Clé « {{ newKey.name }} » créée. Copiez-la maintenant : elle ne sera plus jamais affichée.
                        </p>
                        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <code class="secret flex-1">{{ newKey.key }}</code>
                            <button type="button" class="btn btn-primary" @click="copyKey">
                                {{ copied ? 'Copiée ✓' : 'Copier' }}
                            </button>
                        </div>
                    </div>
                </Transition>

                <!-- Création -->
                <form class="glass fade-up p-6" @submit.prevent="createKey">
                    <label for="name" class="label">Nom de la nouvelle clé</label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input id="name" v-model="createForm.name" type="text" required maxlength="255" placeholder="ex. Script de synchro"
                            class="field flex-1">
                        <button type="submit" class="btn btn-primary" :disabled="createForm.processing">
                            Générer une clé
                        </button>
                    </div>
                    <p v-if="createForm.errors.name" class="mt-2 text-sm text-red-400">{{ createForm.errors.name }}</p>
                </form>

                <!-- Liste -->
                <div class="glass fade-up overflow-hidden">
                    <p v-if="!apiKeys.length" class="p-6 text-center text-gray-400">Aucune clé API pour le moment.</p>

                    <TransitionGroup tag="ul" class="divide-y divide-white/5"
                        enter-active-class="transition duration-300" enter-from-class="opacity-0"
                        leave-active-class="transition duration-200" leave-to-class="opacity-0">
                        <li v-for="apiKey in apiKeys" :key="apiKey.uuid" class="flex flex-col gap-3 p-4 transition-colors hover:bg-electric/5 sm:flex-row sm:items-center">
                            <div class="min-w-0 flex-1">
                                <form v-if="editing === apiKey.uuid" class="flex gap-2" @submit.prevent="updateKey(apiKey)">
                                    <input v-model="editForm.name" type="text" required maxlength="255" autofocus class="field flex-1">
                                    <button type="submit" class="btn btn-primary">OK</button>
                                    <button type="button" class="btn btn-secondary" @click="editing = null">Annuler</button>
                                </form>
                                <template v-else>
                                    <p class="truncate font-medium text-white">{{ apiKey.name }}</p>
                                    <p class="text-xs text-gray-400">Créée le {{ formatDate(apiKey.created_at) }} · <span class="badge">mk_••••••••</span></p>
                                </template>
                                <p v-if="editing === apiKey.uuid && editForm.errors.name" class="mt-1 text-sm text-red-400">{{ editForm.errors.name }}</p>
                            </div>
                            <div v-if="editing !== apiKey.uuid" class="flex gap-2">
                                <button type="button" class="btn btn-secondary" @click="startEdit(apiKey)">Renommer</button>
                                <button type="button" class="btn btn-danger" @click.stop="destroyKey(apiKey)">Supprimer</button>
                            </div>
                        </li>
                    </TransitionGroup>
                </div>

                <!-- Aide -->
                <div class="glass p-6 text-sm text-gray-400">
                    <p class="mb-2 text-gray-300">Utiliser une clé :</p>
                    <code class="secret block overflow-x-auto">curl -H "x-api-key: VOTRE_CLE" {{ route('api.playlists.index') }}</code>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
