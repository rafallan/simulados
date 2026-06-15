<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    BarChart3,
    CheckCircle2,
    FileQuestion,
    KeyRound,
    ListChecks,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { index as documentacaoIndex } from '@/routes/admin/documentacao';
import { index as permissionsIndex } from '@/routes/admin/permissions';
import { simuladosRespondidos } from '@/routes/admin/relatorios';
import { index as rolesIndex } from '@/routes/admin/roles';
import { index as simuladosIndex } from '@/routes/admin/simulados';
import { index as usersIndex } from '@/routes/admin/users';

const secoes = [
    {
        id: 'acessos',
        titulo: 'Usuários, papéis e permissões',
        descricao: 'Controle quem administra o sistema e quais vínculos de acesso cada conta possui.',
        icon: Users,
        regras: [
            'Usuários são contas de acesso ao sistema e podem receber papéis e permissões diretas.',
            'Papéis agrupam permissões e podem ser vinculados a vários usuários.',
            'Permissões também podem ser associadas diretamente a usuários quando houver uma exceção operacional.',
            'A role Admin libera as áreas administrativas, incluindo simulados, acessos, relatórios e esta documentação.',
            'Um administrador não pode excluir a própria conta pela tela de usuários.',
        ],
        passos: [
            'Crie as permissões necessárias em Admin > Permissões.',
            'Crie ou edite papéis em Admin > Papéis e vincule as permissões ao papel.',
            'Crie ou edite usuários em Admin > Usuários e selecione os papéis e permissões diretas.',
        ],
    },
    {
        id: 'simulados',
        titulo: 'Criação de simulados',
        descricao: 'Defina a estrutura da prova e cadastre perguntas e alternativas em uma única etapa.',
        icon: FileQuestion,
        regras: [
            'Todo simulado possui nome, assunto, descrição opcional, quantidade de perguntas, quantidade de respostas por pergunta, limite de tentativas por usuário e status.',
            'A quantidade de perguntas cadastradas deve ser exatamente igual ao total definido no simulado.',
            'Cada pergunta deve ter exatamente a quantidade de alternativas definida no simulado.',
            'Cada pergunta exige uma resposta correta.',
            'A quantidade de alternativas por pergunta deve ficar entre 3 e 5.',
            'O limite de tentativas por usuário deve ficar entre 1 e 100.',
            'Somente simulados com status Publicado aparecem para resposta pelos usuários.',
            'Simulados em Rascunho ou Arquivado não podem ser respondidos.',
        ],
        passos: [
            'Acesse Admin > Simulados e clique em Novo simulado.',
            'Preencha os dados gerais, escolha o status e configure a estrutura de perguntas e alternativas.',
            'Cadastre todas as perguntas, marque a alternativa correta de cada uma e salve.',
            'Revise a tela de detalhes antes de publicar para os usuários.',
        ],
    },
    {
        id: 'relatorios',
        titulo: 'Relatórios de simulados respondidos',
        descricao: 'Acompanhe tentativas finalizadas, usuários participantes, notas e aproveitamento.',
        icon: BarChart3,
        regras: [
            'O relatório considera apenas tentativas com data de fim preenchida.',
            'Cada tentativa registra simulado, usuário, data de início, data de fim, acertos, erros e nota.',
            'A nota é calculada em escala de 0 a 10 com base na proporção de acertos.',
            'As respostas selecionadas ficam vinculadas à tentativa e indicam se cada pergunta foi acertada.',
            'As métricas exibem total de tentativas finalizadas, usuários distintos e média geral das notas.',
        ],
        passos: [
            'Acesse Admin > Relatórios para visualizar as tentativas finalizadas.',
            'Use a tabela para conferir simulado, usuário, acertos, erros, nota e data de resposta.',
            'Use as métricas superiores para acompanhar volume de participação e desempenho geral.',
        ],
    },
];

const statusSimulado = [
    {
        nome: 'Rascunho',
        descricao: 'Usado durante a montagem. Não fica disponível para resposta.',
    },
    {
        nome: 'Publicado',
        descricao: 'Disponível para usuários autenticados responderem até o limite de tentativas.',
    },
    {
        nome: 'Arquivado',
        descricao: 'Mantém o registro histórico, mas bloqueia novas respostas.',
    },
];

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Documentação',
                href: documentacaoIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Documentação" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Documentação"
                description="Regras de negócio e fluxo operacional do sistema de simulados."
            />

            <div class="flex flex-wrap gap-2">
                <Button
                    v-for="secao in secoes"
                    :key="secao.id"
                    as-child
                    size="sm"
                    variant="outline"
                >
                    <a :href="`#${secao.id}`">{{ secao.titulo }}</a>
                </Button>
            </div>
        </div>

        <section class="grid gap-4 md:grid-cols-3">
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <ShieldCheck class="size-4" />
                    Acesso administrativo
                </div>
                <p class="mt-2 text-2xl font-semibold">Admin</p>
                <p class="mt-2 text-sm text-muted-foreground">
                    Esta documentação e os cadastros administrativos são exibidos apenas
                    para usuários com esta role.
                </p>
            </div>
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <ListChecks class="size-4" />
                    Estrutura do simulado
                </div>
                <p class="mt-2 text-2xl font-semibold">3 a 5</p>
                <p class="mt-2 text-sm text-muted-foreground">
                    Cada pergunta deve ter de três a cinco alternativas e exatamente uma
                    resposta correta.
                </p>
            </div>
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <CheckCircle2 class="size-4" />
                    Correção
                </div>
                <p class="mt-2 text-2xl font-semibold">0 a 10</p>
                <p class="mt-2 text-sm text-muted-foreground">
                    A nota é calculada pela proporção entre acertos e total de perguntas.
                </p>
            </div>
        </section>

        <section
            v-for="secao in secoes"
            :id="secao.id"
            :key="secao.id"
            class="scroll-mt-4 rounded-lg border border-sidebar-border/70 bg-background dark:border-sidebar-border"
        >
            <div
                class="flex flex-wrap items-start justify-between gap-4 border-b border-sidebar-border/70 p-5 dark:border-sidebar-border"
            >
                <div class="flex items-start gap-3">
                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-md bg-muted"
                    >
                        <component :is="secao.icon" class="size-5" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold">{{ secao.titulo }}</h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {{ secao.descricao }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 p-5 lg:grid-cols-[1fr_0.8fr]">
                <div>
                    <h3 class="text-sm font-medium">Regras de negócio</h3>
                    <ul class="mt-3 grid gap-3">
                        <li
                            v-for="regra in secao.regras"
                            :key="regra"
                            class="flex gap-3 text-sm leading-6 text-muted-foreground"
                        >
                            <CheckCircle2 class="mt-0.5 size-4 shrink-0 text-emerald-600" />
                            <span>{{ regra }}</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-medium">Fluxo recomendado</h3>
                    <ol class="mt-3 grid gap-3">
                        <li
                            v-for="(passo, index) in secao.passos"
                            :key="passo"
                            class="flex gap-3 text-sm leading-6 text-muted-foreground"
                        >
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-md bg-primary text-xs font-semibold text-primary-foreground"
                            >
                                {{ index + 1 }}
                            </span>
                            <span>{{ passo }}</span>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <section
            class="rounded-lg border border-sidebar-border/70 bg-background p-5 dark:border-sidebar-border"
        >
            <div class="flex items-start gap-3">
                <div
                    class="flex size-10 shrink-0 items-center justify-center rounded-md bg-muted"
                >
                    <KeyRound class="size-5" />
                </div>
                <div>
                    <h2 class="text-lg font-semibold">Status dos simulados</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        O status define se o simulado pode ser respondido ou se fica
                        apenas como cadastro interno.
                    </p>
                </div>
            </div>

            <div class="mt-5 grid gap-3 md:grid-cols-3">
                <div
                    v-for="status in statusSimulado"
                    :key="status.nome"
                    class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
                >
                    <Badge variant="secondary">{{ status.nome }}</Badge>
                    <p class="mt-3 text-sm leading-6 text-muted-foreground">
                        {{ status.descricao }}
                    </p>
                </div>
            </div>
        </section>

        <section
            class="rounded-lg border border-sidebar-border/70 bg-muted/30 p-5 dark:border-sidebar-border"
        >
            <h2 class="text-base font-semibold">Atalhos administrativos</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                <Button as-child size="sm" variant="outline">
                    <Link :href="usersIndex()">Usuários</Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="rolesIndex()">Papéis</Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="permissionsIndex()">Permissões</Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="simuladosIndex()">Simulados</Link>
                </Button>
                <Button as-child size="sm" variant="outline">
                    <Link :href="simuladosRespondidos()">Relatórios</Link>
                </Button>
            </div>
        </section>
    </div>
</template>
