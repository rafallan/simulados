<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    ClipboardCheck,
    FileQuestion,
    Gauge,
    ListChecks,
    Plus,
    Trophy,
    UserCheck,
    Users,
} from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    create as createAdminSimulado,
    show as showAdminSimulado,
} from '@/routes/admin/simulados';
import { dashboard } from '@/routes';
import { index as documentacaoIndex } from '@/routes/admin/documentacao';
import { simuladosRespondidos } from '@/routes/admin/relatorios';
import { index as usersIndex } from '@/routes/admin/users';
import {
    index as userSimuladosIndex,
    responder as responderSimulado,
} from '@/routes/simulados';
import { show as showTentativa } from '@/routes/tentativas-simulado';

type AdminMetricas = {
    total_simulados: number;
    simulados_publicados: number;
    tentativas_finalizadas: number;
    media_geral: string;
    usuarios: number;
};

type UsuarioMetricas = {
    simulados_disponiveis: number;
    tentativas_finalizadas: number;
    melhor_nota: string;
    media_pessoal: string;
};

type SimuladoRecente = {
    id: number;
    nome: string;
    assunto: string;
    status: string;
    status_label: string;
    perguntas_count: number;
    limite_tentativas_por_usuario: number;
    created_at: string | null;
};

type SimuladoDisponivel = {
    id: number;
    nome: string;
    assunto: string;
    descricao: string | null;
    perguntas_count: number;
    limite_tentativas_por_usuario: number;
    tentativas_usuario_count: number;
    tentativas_restantes: number;
};

type TentativaAdmin = {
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

type TentativaUsuario = {
    id: number;
    simulado: {
        id: number;
        nome: string;
        assunto: string;
        quantidade_perguntas: number;
    };
    acertos: number;
    erros: number;
    nota: string;
    respondido_em: string | null;
};

type AdminDashboard = {
    metricas: AdminMetricas;
    simulados_recentes: SimuladoRecente[];
    tentativas_recentes: TentativaAdmin[];
};

type UsuarioDashboard = {
    metricas: UsuarioMetricas;
    simulados_disponiveis: SimuladoDisponivel[];
    historico_recente: TentativaUsuario[];
};

const props = defineProps<{
    isAdmin: boolean;
    admin: AdminDashboard | null;
    usuario: UsuarioDashboard;
}>();

const adminMetricCards = [
    {
        label: 'Simulados',
        value: props.admin?.metricas.total_simulados ?? 0,
        icon: FileQuestion,
    },
    {
        label: 'Publicados',
        value: props.admin?.metricas.simulados_publicados ?? 0,
        icon: ClipboardCheck,
    },
    {
        label: 'Tentativas',
        value: props.admin?.metricas.tentativas_finalizadas ?? 0,
        icon: ListChecks,
    },
    {
        label: 'Média geral',
        value: props.admin?.metricas.media_geral ?? '0,00',
        icon: Gauge,
    },
    {
        label: 'Usuários',
        value: props.admin?.metricas.usuarios ?? 0,
        icon: Users,
    },
];

const usuarioMetricCards = [
    {
        label: 'Disponíveis',
        value: props.usuario.metricas.simulados_disponiveis,
        icon: FileQuestion,
    },
    {
        label: 'Respondidos',
        value: props.usuario.metricas.tentativas_finalizadas,
        icon: ListChecks,
    },
    {
        label: 'Melhor nota',
        value: props.usuario.metricas.melhor_nota,
        icon: Trophy,
    },
    {
        label: 'Média pessoal',
        value: props.usuario.metricas.media_pessoal,
        icon: Gauge,
    },
];

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Dashboard"
                :description="
                    isAdmin
                        ? 'Visão geral dos simulados, respostas e administração do sistema.'
                        : 'Acompanhe seus simulados disponíveis, notas e histórico recente.'
                "
            />

            <div v-if="isAdmin" class="flex flex-wrap gap-2">
                <Button as-child size="sm">
                    <Link :href="createAdminSimulado()">
                        <Plus />
                        Novo simulado
                    </Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="simuladosRespondidos()">Relatórios</Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="documentacaoIndex()">Regras</Link>
                </Button>
            </div>
            <Button v-else as-child size="sm">
                <Link :href="userSimuladosIndex()">
                    <FileQuestion />
                    Ver simulados
                </Link>
            </Button>
        </div>

        <section v-if="isAdmin && admin" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <div
                v-for="card in adminMetricCards"
                :key="card.label"
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-muted-foreground">{{ card.label }}</span>
                    <component :is="card.icon" class="size-4 text-muted-foreground" />
                </div>
                <div class="mt-2 text-2xl font-semibold">{{ card.value }}</div>
            </div>
        </section>

        <section v-else class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="card in usuarioMetricCards"
                :key="card.label"
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-muted-foreground">{{ card.label }}</span>
                    <component :is="card.icon" class="size-4 text-muted-foreground" />
                </div>
                <div class="mt-2 text-2xl font-semibold">{{ card.value }}</div>
            </div>
        </section>

        <template v-if="isAdmin && admin">
            <section class="grid gap-6 xl:grid-cols-[1fr_1fr]">
                <div
                    class="rounded-lg border border-sidebar-border/70 bg-background dark:border-sidebar-border"
                >
                    <div
                        class="flex items-center justify-between gap-4 border-b border-sidebar-border/70 p-4 dark:border-sidebar-border"
                    >
                        <div>
                            <h2 class="font-semibold">Simulados recentes</h2>
                            <p class="text-sm text-muted-foreground">
                                Últimos cadastros e seus status.
                            </p>
                        </div>
                        <Button as-child size="sm" variant="outline">
                            <Link :href="createAdminSimulado()">
                                <Plus />
                                Novo
                            </Link>
                        </Button>
                    </div>

                    <div class="divide-y divide-sidebar-border/70">
                        <div
                            v-if="admin.simulados_recentes.length === 0"
                            class="p-8 text-center text-sm text-muted-foreground"
                        >
                            Nenhum simulado cadastrado.
                        </div>
                        <div
                            v-for="simulado in admin.simulados_recentes"
                            :key="simulado.id"
                            class="flex flex-wrap items-center justify-between gap-4 p-4"
                        >
                            <div class="min-w-0">
                                <div class="font-medium">{{ simulado.nome }}</div>
                                <div class="mt-1 text-sm text-muted-foreground">
                                    {{ simulado.assunto }} ·
                                    {{ simulado.perguntas_count }} perguntas ·
                                    {{ simulado.limite_tentativas_por_usuario }} tentativa(s)
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <Badge
                                    :variant="
                                        simulado.status === 'publicado'
                                            ? 'secondary'
                                            : 'outline'
                                    "
                                >
                                    {{ simulado.status_label }}
                                </Badge>
                                <Button as-child size="sm" variant="ghost">
                                    <Link :href="showAdminSimulado(simulado.id)">
                                        <ArrowRight />
                                    </Link>
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-lg border border-sidebar-border/70 bg-background dark:border-sidebar-border"
                >
                    <div
                        class="flex items-center justify-between gap-4 border-b border-sidebar-border/70 p-4 dark:border-sidebar-border"
                    >
                        <div>
                            <h2 class="font-semibold">Últimas respostas</h2>
                            <p class="text-sm text-muted-foreground">
                                Tentativas finalizadas mais recentes.
                            </p>
                        </div>
                        <Button as-child size="sm" variant="outline">
                            <Link :href="simuladosRespondidos()">Ver relatório</Link>
                        </Button>
                    </div>

                    <div class="divide-y divide-sidebar-border/70">
                        <div
                            v-if="admin.tentativas_recentes.length === 0"
                            class="p-8 text-center text-sm text-muted-foreground"
                        >
                            Nenhuma tentativa finalizada.
                        </div>
                        <div
                            v-for="tentativa in admin.tentativas_recentes"
                            :key="tentativa.id"
                            class="flex flex-wrap items-center justify-between gap-4 p-4"
                        >
                            <div class="min-w-0">
                                <div class="font-medium">
                                    {{ tentativa.simulado.nome }}
                                </div>
                                <div class="mt-1 flex items-center gap-2 text-sm text-muted-foreground">
                                    <UserCheck class="size-4" />
                                    {{ tentativa.usuario.name }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold">Nota {{ tentativa.nota }}</div>
                                <div class="text-sm text-muted-foreground">
                                    {{ tentativa.acertos }} acertos ·
                                    {{ tentativa.respondido_em }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="rounded-lg border border-sidebar-border/70 bg-muted/30 p-4 dark:border-sidebar-border"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">Ações rápidas</h2>
                        <p class="text-sm text-muted-foreground">
                            Atalhos para tarefas frequentes de administração.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button as-child size="sm" variant="outline">
                            <Link :href="usersIndex()">Gerenciar usuários</Link>
                        </Button>
                        <Button as-child size="sm" variant="outline">
                            <Link :href="documentacaoIndex()">Regras do sistema</Link>
                        </Button>
                    </div>
                </div>
            </section>
        </template>

        <template v-else>
            <section class="grid gap-6 xl:grid-cols-[1fr_0.9fr]">
                <div
                    class="rounded-lg border border-sidebar-border/70 bg-background dark:border-sidebar-border"
                >
                    <div
                        class="flex items-center justify-between gap-4 border-b border-sidebar-border/70 p-4 dark:border-sidebar-border"
                    >
                        <div>
                            <h2 class="font-semibold">Simulados disponíveis</h2>
                            <p class="text-sm text-muted-foreground">
                                Publicados e prontos para responder.
                            </p>
                        </div>
                        <Button as-child size="sm" variant="outline">
                            <Link :href="userSimuladosIndex()">Ver todos</Link>
                        </Button>
                    </div>

                    <div class="divide-y divide-sidebar-border/70">
                        <div
                            v-if="usuario.simulados_disponiveis.length === 0"
                            class="p-8 text-center text-sm text-muted-foreground"
                        >
                            Nenhum simulado publicado no momento.
                        </div>
                        <div
                            v-for="simulado in usuario.simulados_disponiveis"
                            :key="simulado.id"
                            class="flex flex-wrap items-center justify-between gap-4 p-4"
                        >
                            <div class="min-w-0">
                                <div class="font-medium">{{ simulado.nome }}</div>
                                <div class="mt-1 text-sm text-muted-foreground">
                                    {{ simulado.assunto }} ·
                                    {{ simulado.perguntas_count }} perguntas ·
                                    {{ simulado.tentativas_restantes }} restante(s)
                                </div>
                            </div>
                            <Button
                                v-if="simulado.tentativas_restantes > 0"
                                as-child
                                size="sm"
                            >
                                <Link :href="responderSimulado(simulado.id)">
                                    Responder
                                </Link>
                            </Button>
                            <Button v-else size="sm" variant="outline" disabled>
                                Limite atingido
                            </Button>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-lg border border-sidebar-border/70 bg-background dark:border-sidebar-border"
                >
                    <div
                        class="border-b border-sidebar-border/70 p-4 dark:border-sidebar-border"
                    >
                        <h2 class="font-semibold">Histórico recente</h2>
                        <p class="text-sm text-muted-foreground">
                            Suas últimas tentativas finalizadas.
                        </p>
                    </div>

                    <div class="divide-y divide-sidebar-border/70">
                        <div
                            v-if="usuario.historico_recente.length === 0"
                            class="p-8 text-center text-sm text-muted-foreground"
                        >
                            Você ainda não respondeu simulados.
                        </div>
                        <div
                            v-for="tentativa in usuario.historico_recente"
                            :key="tentativa.id"
                            class="flex flex-wrap items-center justify-between gap-4 p-4"
                        >
                            <div class="min-w-0">
                                <div class="font-medium">
                                    {{ tentativa.simulado.nome }}
                                </div>
                                <div class="mt-1 text-sm text-muted-foreground">
                                    {{ tentativa.acertos }} acertos ·
                                    {{ tentativa.erros }} erros ·
                                    {{ tentativa.respondido_em }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <Badge variant="secondary">
                                    Nota {{ tentativa.nota }}
                                </Badge>
                                <Button as-child size="sm" variant="ghost">
                                    <Link :href="showTentativa(tentativa.id)">
                                        <ArrowRight />
                                    </Link>
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </template>
    </div>
</template>
