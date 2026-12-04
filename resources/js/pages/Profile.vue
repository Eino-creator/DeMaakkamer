<script setup lang="ts">
import {Head, useForm, usePage} from '@inertiajs/vue3';
import {computed} from 'vue';
import {Avatar, AvatarFallback} from '@/components/ui/avatar';
import {Badge} from '@/components/ui/badge';
import {Button} from '@/components/ui/button';
import {Card, CardContent, CardHeader, CardTitle} from '@/components/ui/card';
import {
    Attachment,
    AttachmentContent,
    AttachmentDescription,
    AttachmentGroup,
    AttachmentMedia,
} from "@/components/ui/attachment";
import {ButtonGroup} from "@/components/ui/button-group";
import {Input} from "@/components/ui/input";
import InputError from "@/components/InputError.vue";

const page = usePage();

const user = computed(() => page.props.auth.user);


interface Profile {
    id: number;
    name: string;
    email: string;
    role: number;
    created_at: string;
}

interface Picture {
    id: number;
    path: string;
    uploaded_at: string;
}

const imageForm = useForm<{ file: File | null }>({
    file: null
})


const {profile, pictures} = defineProps<{ profile: Profile, pictures: Picture[] }>();

const roleLabel = computed(() => {
    if (profile.role === 0) return 'Opdrachtgever';
    if (profile.role === 1) return 'Aannemer';
    if (profile.role === 2) return 'Beheerder';
    return 'Gebruiker';
});

function formatDate(value: string) {
    return new Date(value).toLocaleDateString('nl-NL', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
}

function goBack() {
    window.history.length > 1 ? window.history.back() : window.location.assign('/');
}

function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    imageForm.file = input.files?.[0] ?? null;
}

function uploadImage() {
    if (!imageForm.file) return;

    imageForm.post('/users/' + profile.id + '/upload-picture', {
        forceFormData: true,
        onSuccess: () => imageForm.reset(),
    });
}

</script>

<template>
    <Head :title="`${profile.name} - Profiel`"/>
    <div>
        <form v-if="user.role === 1" @submit.prevent="uploadImage">
            <ButtonGroup>
                <div>
                    <Input
                        type="file"
                        accept=".jpg,.png,.jpeg"
                        class="border border-gray-300"
                        @change="handleFileChange"
                    />
                    <InputError :message="imageForm.errors.file"/>
                </div>
                <Button type="submit">
                    Voeg Bestand toe
                </Button>
            </ButtonGroup>
        </form>
    </div>

    <div class="mx-auto w-full max-w-2xl p-4">
        <Card>
            <CardHeader>
                <div class="flex items-center gap-4">
                    <div>
                        <CardTitle class="text-xl">{{ profile.name }}</CardTitle>
                        <Badge class="mt-2" variant="secondary">{{ roleLabel }}</Badge>
                    </div>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <div>
                    <p class="text-sm text-muted-foreground">Lid sinds</p>
                    <p class="font-medium">{{ formatDate(profile.created_at) }}</p>
                </div>

                <Button type="button" variant="outline" @click="goBack">
                    Terug
                </Button>
            </CardContent>
        </Card>
        <div>
            <AttachmentGroup class="w-full">
                <template v-for="image in pictures" :key="image.id">
                    <Attachment orientation="vertical">
                        <AttachmentMedia variant="image">
                            <img :src="image.path" alt="project image">
                        </AttachmentMedia>
                        <AttachmentContent>
                            <AttachmentDescription>{{ image.uploaded_at }}</AttachmentDescription>
                        </AttachmentContent>
                    </Attachment>
                </template>
            </AttachmentGroup>
        </div>
    </div>
</template>
