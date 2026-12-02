<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    Field,
    FieldDescription,
    FieldLabel,
    FieldTitle,
} from '@/components/ui/field'
import {requester} from '@/routes';
import {Input} from "@/components/ui/input";
import {Textarea} from "@/components/ui/textarea";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import {Button} from "@/components/ui/button";

const form = useForm({
    name: '',
});

function submit() {
    form.post('/materials', {
        preserveScroll: true,
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Admin Dashboard',
                href: requester(),
            },
        ],
    },
});

</script>

<template>
    <Head title="Admin Dashboard"/>

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <form @submit.prevent="submit">
            <Field>
                <FieldTitle>Nieuw materiaal toevoegen</FieldTitle>
                <FieldLabel for="material" class="text-sm font-medium leading-6 text-gray-900">
                    Materiaal
                </FieldLabel>
                <Input id="material" v-model="form.name" name="name" type="text" placeholder="Voer materiaal in" required/>
                <Button class="mt-4" type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Bezig...' : 'Verstuur aanvraag' }}
                </Button>
            </Field>
        </form>
    </div>
</template>
