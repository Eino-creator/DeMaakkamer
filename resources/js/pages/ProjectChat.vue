<script setup lang="ts">
import {Head, useForm, usePage} from '@inertiajs/vue3';
import {dashboard} from "@/routes";
import {Field, FieldDescription, FieldLabel, FieldTitle} from "@/components/ui/field";
import {Textarea} from "@/components/ui/textarea";
import {Button} from "@/components/ui/button";
import {computed} from "vue";
import {Input} from "@/components/ui/input";
import {ButtonGroup} from "@/components/ui/button-group";

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Project',
                href: dashboard(),
            },
        ],
    },
});

const page = usePage();

const user = computed(() => page.props.auth.user);

interface Project {
    id: number;
    name: string;
    measurements: string;
    material_id: number | null;
}

interface Message {
    id: number;
    message: string;
    sender_id: number;
    receiver_id: number;
    project_id: number;
    created_at: string;
    updated_at: string;
    sender: {
        id: number;
        name: string;
        email: string;
        role: number;
        created_at: string;
        updated_at: string;
    };
    receiver: {
        id: number;
        name: string;
        email: string;
        role: number;
        created_at: string;
        updated_at: string;
    };
}

const {project, messages} = defineProps<{ project: Project, messages: Message[] }>();

const form = useForm({
    message: '',
});

function submit() {
    form.post('/projects/' + project.id + '/send-message',
        {
            preserveScroll: true,
        });
}

function formatDate(value: string) {
    return new Date(value).toLocaleString('nl-NL', {
        dateStyle: 'short',
        timeStyle: 'medium',
        timeZone: 'Europe/Amsterdam',
    });
}

</script>

<template>
    <Head title="Project"/>

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="flex items-center justify-between">
            <FieldTitle>Project Berichten</FieldTitle>
            <ButtonGroup v-if="user.role === 1">
                <Input placeholder="price">

                </Input>
                <Button>
                    accept
                </Button>
            </ButtonGroup>
            <ButtonGroup v-else>
                <Button class="bg-white text-black border border-gray-300 hover:bg-gray-300">
                    € 35,67
                </Button>
                <Button>
                    accept
                </Button>
            </ButtonGroup>
        </div>
        <form @submit.prevent="submit">
            <Field>
                <FieldDescription>Hier kan je de berichten versturen voor jouw project.</FieldDescription>

                <Textarea
                    id="message"
                    v-model="form.message"
                    name="message"
                    placeholder="Voer bericht in"
                    :rows="3"
                    required
                />
                <Button class="mt-4" type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Bezig...' : 'Verstuur Bericht' }}
                </Button>
            </Field>
        </form>
        <div class="mt-4">
            <h3 class="text-lg font-semibold">Berichten</h3>
            <div v-for="message in messages" :key="message.id" class="mt-2 p-2 border rounded">
                <p><strong>{{ message.sender.name }}:</strong> {{ message.message }}</p>
                <p class="text-sm text-gray-500">{{ formatDate(message.created_at) }}</p>
            </div>
        </div>
    </div>
</template>
