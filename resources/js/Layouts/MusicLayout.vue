<template>
    <div class="min-h-screen">
        <nav class="glass-nav sticky top-0 z-40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-8">
                        <Link :href="route('home')" class="flex items-center gap-2">
                            <img class="h-8 w-auto" src="/images/spotify.png" alt="">
                            <span class="gradient-text hidden text-lg font-extrabold tracking-wide sm:inline">music-app</span>
                        </Link>
                        <div class="hidden gap-6 sm:flex">
                            <Link
                                :href="route('tracks.index')"
                                class="nav-link"
                                :class="{ active: route().current().includes('tracks.') }"
                            >Musiques</Link>
                            <Link
                                v-if="$page.props.auth.user"
                                :href="route('playlists.index')"
                                class="nav-link"
                                :class="{ active: route().current().includes('playlists.') }"
                            >Mes playlists</Link>
                            <Link
                                v-if="$page.props.auth.user"
                                :href="route('api-keys.index')"
                                class="nav-link"
                                :class="{ active: route().current().includes('api-keys.') }"
                            >Clés API</Link>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <template v-if="! $page.props.auth.user">
                            <Link
                                :href="route('login')"
                                class="btn btn-secondary"
                            >Connexion</Link>
                            <Link
                                :href="route('register')"
                                class="btn btn-primary"
                            >Inscription</Link>
                        </template>
                        <Link
                            v-else
                            :href="route('logout')"
                            class="btn btn-secondary"
                            method="post"
                            as="button"
                            preserve-scroll
                        >Logout</Link>
                    </div>
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="fade-up flex flex-wrap items-center justify-between gap-4">
                <h4 class="gradient-text my-8 text-4xl font-extrabold">
                    <slot name="title" />
                </h4>
                <div>
                    <slot name="action" />
                </div>
            </div>
            <slot name="content" />
        </main>
    </div>
</template>

<script>
export default {
    name: 'MusicLayout',
}
</script>
