<script setup>
defineProps({ title: String });
</script>

<template>
    <section class="glass fade-up p-6">
        <h3 v-if="title" class="mb-4 text-lg font-semibold text-white">{{ title }}</h3>
        <slot />
    </section>
</template>
