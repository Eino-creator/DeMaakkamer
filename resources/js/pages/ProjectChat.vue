<script setup lang="ts">
import {Head, useForm, usePage} from '@inertiajs/vue3';
import {dashboard} from "@/routes";
import {Field, FieldDescription, FieldTitle} from "@/components/ui/field";
import {Textarea} from "@/components/ui/textarea";
import {Button} from "@/components/ui/button";
import {computed} from "vue";
import {Input} from "@/components/ui/input";
import InputError from '@/components/InputError.vue';
import {ButtonGroup} from "@/components/ui/button-group";
import {Attachment, AttachmentContent, AttachmentMedia, AttachmentTitle} from "@/components/ui/attachment";
import {FileTextIcon} from '@lucide/vue'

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
    requester_id: number;
    contractor_id: number | null;
    cost: number | null;
    project_accepted: boolean;
    cost_accepted: boolean;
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

interface PrintFile {
    id: number;
    name: string;
    type: string;
    size: number;
    path: string;
    project_id: number;
    uploader_id: number;
    uploaded_at: string;
    created_at: string;
    updated_at: string;
}

const {project, messages, print_file } = defineProps<{ project: Project, messages: Message[], print_file: PrintFile[] }>();

const messageForm = useForm({
    message: '',
});

const costForm = useForm({
    cost: '',
});

const fileForm = useForm<{ file: File | null }>({
    file: null,
});

function submitMessage() {
    messageForm.post('/projects/' + project.id + '/send-message',
        {
            preserveScroll: true,
        });
}

function submitCost() {
    costForm.post('/projects/' + project.id + '/send-cost',
        {
            preserveScroll: true,
        });
}

function acceptCost() {
    costForm.post('/projects/' + project.id + '/accept-cost',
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

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    fileForm.file = input.files?.[0] ?? null;
}

function uploadFile() {
    if (!fileForm.file) return;

    fileForm.post('/projects/' + project.id + '/upload-file', {
        forceFormData: true,
        onSuccess: () => fileForm.reset(),
    });
}

function downloadFile(fileId: number) {
    window.location.href = `/projects/${project.id}/download-file/${fileId}`;
}

function downloadInvoice() {
    window.location.href = `/projects/${project.id}/invoice`;
}

function viewContractor() {
    if (!project.contractor_id) return;
    window.location.href = `/users/${project.contractor_id}/profile`;
}
</script>

<template>
    <Head title="Project"/>
    <div v-if="project.project_accepted || user.role === 1" class="flex w-full flex-row rounded-xl p-4">
        <Button @click="viewContractor" >
            Bekijk Printer Profiel
        </Button>
    </div>

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="flex items-center justify-between">
            <FieldTitle>Project Berichten</FieldTitle>
            <form v-if="user.role === 1 && !project.cost_accepted" @submit.prevent="submitCost">
                <ButtonGroup>
                    <Input id="project-price" v-model="costForm.cost" name="price" type="text"
                           placeholder="Voer prijs in" required/>
                    <Button type="submit" :disabled="costForm.processing">
                        {{ costForm.processing ? 'Bezig...' : 'Verzend' }}
                    </Button>
                </ButtonGroup>
            </form>
            <form v-else-if="user.role === 0 && !project.cost_accepted" @submit.prevent="acceptCost">
                <ButtonGroup>
                    <Button class="bg-white text-black border border-gray-300 hover:bg-gray-300" type="submit"
                            :disabled="costForm.processing">
                        {{ project.cost }}
                    </Button>
                    <Button type="submit">
                        accept
                    </Button>
                </ButtonGroup>
            </form>
            <form v-if="user.role === 0 && project.cost_accepted" @submit.prevent="uploadFile">
                <ButtonGroup>
                    <div>
                        <Input
                            type="file"
                            accept=".obj,.stl,.3mf"
                            class="border border-gray-300"
                            @change="handleFileChange"
                        />
                        <InputError :message="fileForm.errors.file" />
                    </div>
                    <Button type="submit">
                        Voeg Bestand toe
                    </Button>
                </ButtonGroup>
            </form>
            <Attachment
                v-if="user.role === 1 && print_file"
                v-for="file in print_file"
                :key="file.id"
                @click="downloadFile(file.id)"
                class="cursor-pointer"
                size="xs"
            >
                <AttachmentMedia>
                    <FileTextIcon/>
                </AttachmentMedia>
                <AttachmentContent>
                    <AttachmentTitle>{{ file.name }}</AttachmentTitle>
                </AttachmentContent>
            </Attachment>
        </div>
        <form @submit.prevent="submitMessage">
            <Field>
                <FieldDescription>Hier kan je de berichten versturen voor jouw project.</FieldDescription>

                <Textarea
                    id="message"
                    v-model="messageForm.message"
                    name="message"
                    placeholder="Voer bericht in"
                    :rows="3"
                    required
                />
                <Button class="mt-4" type="submit" :disabled="messageForm.processing">
                    {{ messageForm.processing ? 'Bezig...' : 'Verstuur Bericht' }}
                </Button>
            </Field>
        </form>
        <div class="mt-4">
            <h3 class="text-lg font-semibold">Berichten</h3>
            <div v-for="message in messages" :key="message.id" class="mt-2 p-2 border rounded">
                <p><strong>{{ message.sender.name }}:</strong> {{ message.message }}</p>
                <p class="text-sm text-gray-500">{{ formatDate(message.created_at) }}</p>
            </div>
            <Button v-if="project.cost_accepted" type="button" class="w-full mt-4" @click="downloadInvoice">
                Download factuur
            </Button>
        </div>
    </div>
</template>
