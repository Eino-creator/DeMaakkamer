<script setup lang="ts">
import {Head, useForm} from '@inertiajs/vue3';
import {contractor} from '@/routes';
import {Card} from "@/components/ui/card";
import {Button} from "@/components/ui/button";

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Printwerker Dashboard',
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

const form = useForm({
    project_accepted: true,
});


function submit(id: number) {
    console.log('submit', form);
    form.patch('/projects/' + id + '/accept', {
        preserveScroll: true,
    });
}



</script>

<template>
    <Head title="Printwerker Dashboard"/>

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <Card v-for="project in projects" :key="project.id" class="w-full">
                <h3 class="text-lg font-semibold">Naam: {{ project.name }}</h3>
                <p class="text-sm text-gray-600">Afmetingen: {{ project.measurements }}</p>
                <p class="text-sm text-gray-600">Materiaal: {{ project.material_id }}</p>
                <Button class="mt-4" :disabled="form.processing" @click="submit(project.id)">
                    Accepteer project
                </Button>
            </Card>
        </div>
    </div>
</template>
