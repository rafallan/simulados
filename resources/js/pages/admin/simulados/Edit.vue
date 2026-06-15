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

type Simulado = {
    id: number;
    nome: string;
    assunto: string;
    descricao: string | null;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    status: string;
    perguntas: {
        enunciado: string;
        explicacao: string | null;
        resposta_correta: number;
        respostas: {
            texto: string;
        }[];
    }[];
};

const props = defineProps<{
    simulado: Simulado;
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
                title: 'Editar',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head :title="`Editar ${simulado.nome}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Editar simulado"
            :description="simulado.nome"
        />

        <SimuladoForm
            :action="routeForm(SimuladoController.update(props.simulado.id))"
            :status-options="statusOptions"
            :simulado="simulado"
            submit-label="Atualizar simulado"
        />
    </div>
</template>
