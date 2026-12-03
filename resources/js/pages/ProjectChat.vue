<script setup lang="ts">
import {Head} from '@inertiajs/vue3';
import {dashboard} from "@/routes";
import {Field, FieldDescription, FieldLabel, FieldTitle} from "@/components/ui/field";
import {Textarea} from "@/components/ui/textarea";
import {Button} from "@/components/ui/button";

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

</script>

<template>
    <Head title="Project"/>

    <div
        class="flex h-full w-full flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <form @submit.prevent="submit">
            <Field>
                <FieldTitle>Project Berichten</FieldTitle>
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
    </div>
</template>
