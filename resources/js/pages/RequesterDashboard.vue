<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import {
    Field,
    FieldContent,
    FieldDescription,
    FieldError,
    FieldGroup,
    FieldLabel,
    FieldLegend,
    FieldSeparator,
    FieldSet,
    FieldTitle,
} from '@/components/ui/field'
import { requester } from '@/routes';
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
    <Head title="Aanvrager Dashboard" />

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <Field>
            <field-title>Project aanvragen</field-title>
            <FieldDescription>Hier kan je de data aangeven van jouw project.</FieldDescription>
            <FieldLabel for="project-name" class="text-sm font-medium leading-6 text-gray-900">
                Project naam
            </FieldLabel>
            <Input id="project-name" type="text" placeholder="Voer projectnaam in" />
            <FieldLabel for="measurements" class="text-sm font-medium leading-6 text-gray-900">
                Afmetingen
            </FieldLabel>
            <Textarea
                id="measurements"
                placeholder="Voer afmetingen in"
                :rows="3"
            />
            <FieldLabel for="material" class="text-sm font-medium leading-6 text-gray-900">
                Materiaal
            </FieldLabel>
            <Select>
                <SelectTrigger>
                    <SelectValue placeholder="Selecteer materiaal" />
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
            <Button class="mt-4" type="submit">Verstuur aanvraag</Button>
        </Field>
    </div>
</template>
