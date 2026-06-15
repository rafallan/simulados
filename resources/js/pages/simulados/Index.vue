<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { FileQuestion, PlayCircle } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';

type SimuladoListItem = {
    id: number;
    nome: string;
    assunto: string;
    descricao: string | null;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    tentativas_usuario_count: number;
    tentativas_restantes: number;
    perguntas_count: number;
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

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Simulados',
                href: '/simulados',
            },
        ],
    },
});
</script>

<template>
    <Head title="Simulados" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Simulados"
            description="Escolha um simulado publicado para responder."
        />

        <div
            class="overflow-hidden rounded-lg border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full min-w-[860px] text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Simulado</th>
                        <th class="px-4 py-3 font-medium">Assunto</th>
                        <th class="px-4 py-3 font-medium">Estrutura</th>
                        <th class="px-4 py-3 font-medium">Tentativas</th>
                        <th class="px-4 py-3 text-right font-medium">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="simulados.data.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nenhum simulado publicado.
                        </td>
                    </tr>
                    <tr
                        v-for="simulado in simulados.data"
                        :key="simulado.id"
                        class="bg-background"
                    >
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ simulado.nome }}</div>
                            <div
                                v-if="simulado.descricao"
                                class="line-clamp-1 text-xs text-muted-foreground"
                            >
                                {{ simulado.descricao }}
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ simulado.assunto }}</td>
                        <td class="px-4 py-3">
                            {{ simulado.quantidade_perguntas }} perguntas,
                            {{ simulado.quantidade_respostas_por_pergunta }} alternativas
                        </td>
                        <td class="px-4 py-3">
                            <Badge
                                :variant="
                                    simulado.tentativas_restantes > 0
                                        ? 'secondary'
                                        : 'outline'
                                "
                            >
                                {{ simulado.tentativas_usuario_count }}/{{
                                    simulado.limite_tentativas_por_usuario
                                }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <Button
                                    v-if="simulado.tentativas_restantes > 0"
                                    as-child
                                    size="sm"
                                >
                                    <Link :href="`/simulados/${simulado.id}/responder`">
                                        <PlayCircle />
                                        Responder
                                    </Link>
                                </Button>
                                <Button v-else size="sm" variant="outline" disabled>
                                    Limite atingido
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
