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
    measurements: '',
    material_id: '',
});

function submit() {
    form.post('/projects', {
        preserveScroll: true,
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Aanvrager Dashboard',
                href: requester(),
            },
        ],
    },
});

</script>

<template>
    <Head title="Aanvrager Dashboard"/>

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <form @submit.prevent="submit">
            <Field>
                <FieldTitle>Project aanvragen</FieldTitle>
                <FieldDescription>Hier kan je de data aangeven van jouw project.</FieldDescription>
                <FieldLabel for="project-name" class="text-sm font-medium leading-6 text-gray-900">
                    Project naam
                </FieldLabel>
                <Input id="project-name" v-model="form.name" name="name" type="text" placeholder="Voer projectnaam in" required/>
                <FieldLabel for="measurements" class="text-sm font-medium leading-6 text-gray-900">
                    Afmetingen
                </FieldLabel>
                <Textarea
                    id="measurements"
                    v-model="form.measurements"
                    name="measurements"
                    placeholder="Voer afmetingen in"
                    :rows="3"
                    required
                />
                <FieldLabel for="material" class="text-sm font-medium leading-6 text-gray-900">
                    Materiaal
                </FieldLabel>
                <Select v-model="form.material_id" name="material" required>
                    <SelectTrigger>
                        <SelectValue placeholder="Selecteer materiaal"/>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="PLA">
                            PLA
                        </SelectItem>
                        <SelectItem value="ABS">
                            ABS
                        </SelectItem>
                        <SelectItem value="PETG">
                            PETG
                        </SelectItem>

                    </SelectContent>
                </Select>
                <Button class="mt-4" type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Bezig...' : 'Verstuur aanvraag' }}
                </Button>
            </Field>
        </form>
    </div>
</template>
