<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ClipboardList, UserCheck } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { simuladosRespondidos } from '@/routes/admin/relatorios';

type Metricas = {
    total_tentativas: number;
    usuarios: number;
    media_nota: string;
};

type TentativaRelatorio = {
    id: number;
    simulado: {
        id: number;
        nome: string;
        assunto: string;
        quantidade_perguntas: number;
    };
    usuario: {
        id: number;
        name: string;
        email: string;
    };
    acertos: number;
    erros: number;
    nota: string;
    respondido_em: string | null;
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
    metricas: Metricas;
    tentativas: Paginated<TentativaRelatorio>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Relatório',
                href: simuladosRespondidos(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Relatório de simulados respondidos" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading
            title="Simulados respondidos"
            description="Acompanhe quem respondeu cada simulado e quantas perguntas acertou."
        />

        <section class="grid gap-4 md:grid-cols-3">
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="text-sm text-muted-foreground">Tentativas</div>
                <div class="mt-1 text-2xl font-semibold">
                    {{ metricas.total_tentativas }}
                </div>
            </div>
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="text-sm text-muted-foreground">Usuários</div>
                <div class="mt-1 text-2xl font-semibold">
                    {{ metricas.usuarios }}
                </div>
            </div>
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="text-sm text-muted-foreground">Média geral</div>
                <div class="mt-1 text-2xl font-semibold">
                    {{ metricas.media_nota }}
                </div>
            </div>
        </section>

        <div
            class="overflow-hidden rounded-lg border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full min-w-[920px] text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Simulado</th>
                        <th class="px-4 py-3 font-medium">Usuário</th>
                        <th class="px-4 py-3 font-medium">Acertos</th>
                        <th class="px-4 py-3 font-medium">Erros</th>
                        <th class="px-4 py-3 font-medium">Nota</th>
                        <th class="px-4 py-3 font-medium">Respondido em</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="tentativas.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            <ClipboardList class="mx-auto mb-2 size-5" />
                            Nenhum simulado respondido.
                        </td>
                    </tr>
                    <tr
                        v-for="tentativa in tentativas.data"
                        :key="tentativa.id"
                        class="bg-background"
                    >
                        <td class="px-4 py-3">
                            <div class="font-medium">
                                {{ tentativa.simulado.nome }}
                            </div>
                            <div class="text-xs text-muted-foreground">
                                {{ tentativa.simulado.assunto }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-start gap-2">
                                <UserCheck class="mt-0.5 size-4 text-muted-foreground" />
                                <div>
                                    <div class="font-medium">
                                        {{ tentativa.usuario.name }}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ tentativa.usuario.email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            {{ tentativa.acertos }} /
                            {{ tentativa.simulado.quantidade_perguntas }}
                        </td>
                        <td class="px-4 py-3">{{ tentativa.erros }}</td>
                        <td class="px-4 py-3 font-medium">{{ tentativa.nota }}</td>
                        <td class="px-4 py-3">{{ tentativa.respondido_em }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            class="flex flex-wrap items-center justify-between gap-3 text-sm text-muted-foreground"
        >
            <div v-if="tentativas.total > 0">
                Exibindo {{ tentativas.from }}-{{ tentativas.to }} de
                {{ tentativas.total }}
            </div>
            <div v-else>Sem registros</div>

            <div class="flex gap-2">
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!tentativas.prev_page_url"
                >
                    <Link
                        :href="tentativas.prev_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Anterior
                    </Link>
                </Button>
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!tentativas.next_page_url"
                >
                    <Link
                        :href="tentativas.next_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Próxima
                    </Link>
                </Button>
            </div>
        </div>
    </div>
</template>
