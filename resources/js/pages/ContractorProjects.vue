<script setup lang="ts">
import {Head, router} from '@inertiajs/vue3';
import {contractor} from '@/routes';
import {Card} from "@/components/ui/card";

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Printer Projecten',
                href: contractor(),
            },
        ],
    },
});

interface Project {
    id: number;
    name: string;
    measurements: string;
    material_id: number | null;
}

const {projects} = defineProps<{ projects: Project[] }>();

function showProject(project: Project) {
    router.get(`/projects/${project.id}/chat`, {
        preserveScroll: true,
    });
}

</script>

<template>
    <Head title="Printer Projecten"/>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <Card v-for="project in projects" :key="project.id" class="w-full">
                <h3 class="text-lg font-semibold">Naam: {{ project.name }}</h3>
                <p class="text-sm text-gray-600">Afmetingen: {{ project.measurements }}</p>
                <p class="text-sm text-gray-600">Materiaal: {{ project.material_id }}</p>
                <button
                    @click="showProject(project)"
                    class="mt-2 rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-600"
                >
                    Chat
                </button>
            </Card>
        </div>
    </div>
</template>
