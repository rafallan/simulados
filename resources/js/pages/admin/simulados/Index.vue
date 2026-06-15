<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Eye, FileQuestion, Pencil, Plus, Trash2 } from '@lucide/vue';
import SimuladoController from '@/actions/App/Http/Controllers/Admin/SimuladoController';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, edit, index, show } from '@/routes/admin/simulados';

type SimuladoListItem = {
    id: number;
    nome: string;
    assunto: string;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    status: string;
    status_label: string;
    perguntas_count: number;
    created_at: string | null;
};

type Paginated<T> = {
    data: T[];
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

defineProps<{
    simulados: Paginated<SimuladoListItem>;
}>();

const statusVariant = (status: string): 'default' | 'secondary' | 'outline' => {
    if (status === 'publicado') {
        return 'default';
    }

    if (status === 'arquivado') {
        return 'outline';
    }

    return 'secondary';
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Simulados',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Simulados" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Simulados"
                description="Gerencie os simulados disponíveis para publicação."
            />

            <Button as-child>
                <Link :href="create()">
                    <Plus />
                    Novo simulado
                </Link>
            </Button>
        </div>

        <div
            class="overflow-hidden rounded-lg border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full min-w-[860px] text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nome</th>
                        <th class="px-4 py-3 font-medium">Assunto</th>
                        <th class="px-4 py-3 font-medium">Estrutura</th>
                        <th class="px-4 py-3 font-medium">Tentativas</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Criado em</th>
                        <th class="px-4 py-3 text-right font-medium">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="simulados.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nenhum simulado cadastrado.
                        </td>
                    </tr>
                    <tr
                        v-for="simulado in simulados.data"
                        :key="simulado.id"
                        class="bg-background"
                    >
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ simulado.nome }}</div>
                            <div class="text-xs text-muted-foreground">
                                {{ simulado.perguntas_count }} perguntas cadastradas
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ simulado.assunto }}</td>
                        <td class="px-4 py-3">
                            {{ simulado.quantidade_perguntas }} x
                            {{ simulado.quantidade_respostas_por_pergunta }}
                        </td>
                        <td class="px-4 py-3">
                            {{ simulado.limite_tentativas_por_usuario }} por usuário
                        </td>
                        <td class="px-4 py-3">
                            <Badge :variant="statusVariant(simulado.status)">
                                {{ simulado.status_label }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3">{{ simulado.created_at }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link :href="show(simulado.id)" title="Ver">
                                        <Eye />
                                    </Link>
                                </Button>
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link :href="edit(simulado.id)" title="Editar">
                                        <Pencil />
                                    </Link>
                                </Button>
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link
                                        :href="SimuladoController.destroy(simulado.id)"
                                        method="delete"
                                        as="button"
                                        title="Excluir"
                                    >
                                        <Trash2 />
                                    </Link>
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            class="flex flex-wrap items-center justify-between gap-3 text-sm text-muted-foreground"
        >
            <div v-if="simulados.total > 0">
                Exibindo {{ simulados.from }}-{{ simulados.to }} de
                {{ simulados.total }}
            </div>
            <div v-else class="flex items-center gap-2">
                <FileQuestion class="size-4" />
                Sem registros
            </div>

            <div class="flex gap-2">
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!simulados.prev_page_url"
                >
                    <Link
                        :href="simulados.prev_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Anterior
                    </Link>
                </Button>
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!simulados.next_page_url"
                >
                    <Link
                        :href="simulados.next_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Próxima
                    </Link>
                </Button>
            </div>
        </div>
    </div>
</template>
