<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import SimuladoController from '@/actions/App/Http/Controllers/Admin/SimuladoController';
import Heading from '@/components/Heading.vue';
import { routeForm } from '@/lib/routeForm';
import { index } from '@/routes/admin/simulados';
import SimuladoForm from './Partials/SimuladoForm.vue';

type StatusOption = {
    value: string;
    label: string;
};

defineProps<{
    statusOptions: StatusOption[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Simulados',
                href: index(),
            },
            {
                title: 'Novo simulado',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head title="Novo simulado" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Novo simulado"
            description="Cadastre perguntas e alternativas em uma única etapa."
        />

        <SimuladoForm
            :action="routeForm(SimuladoController.store())"
            :status-options="statusOptions"
            submit-label="Salvar simulado"
        />
    </div>
</template>
