<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    CheckCircle2,
    Clock3,
    FileQuestion,
    ListChecks,
    ShieldCheck,
} from '@lucide/vue';
import { dashboard, login, register } from '@/routes';
import { index as simuladosIndex } from '@/routes/simulados';

const etapas = [
    {
        titulo: 'Escolha um simulado',
        descricao: 'Veja os temas publicados e a quantidade de tentativas disponíveis.',
        icon: FileQuestion,
    },
    {
        titulo: 'Responda no seu ritmo',
        descricao: 'Cada questão apresenta alternativas objetivas e progresso claro.',
        icon: ListChecks,
    },
    {
        titulo: 'Acompanhe o resultado',
        descricao: 'Notas, acertos e erros ficam registrados para consulta.',
        icon: BarChart3,
    },
];

const metricas = [
    {
        valor: '10',
        rotulo: 'questões',
    },
    {
        valor: '4',
        rotulo: 'alternativas',
    },
    {
        valor: '2',
        rotulo: 'tentativas',
    },
];
</script>

<template>
    <Head title="Simulados" />

    <div
        class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-zinc-50"
    >
        <header class="border-b border-zinc-200/80 dark:border-zinc-800">
            <div
                class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-6 py-4 lg:px-8"
            >
                <Link :href="$page.props.auth.user ? dashboard() : '/'" class="flex items-center gap-3">
                    <span
                        class="flex size-10 items-center justify-center rounded-md bg-teal-600 text-white shadow-sm shadow-teal-950/10"
                    >
                        <ListChecks class="size-5" />
                    </span>
                    <span class="text-base font-semibold tracking-normal">
                        Simulados
                    </span>
                </Link>

                <nav class="flex items-center gap-2 text-sm">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="simuladosIndex()"
                            class="hidden rounded-md px-3 py-2 font-medium text-zinc-700 transition hover:bg-zinc-200/70 md:inline-flex dark:text-zinc-200 dark:hover:bg-zinc-800"
                        >
                            Ver simulados
                        </Link>
                        <Link
                            :href="dashboard()"
                            class="inline-flex h-9 items-center justify-center rounded-md bg-zinc-950 px-4 font-medium text-white transition hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-950 dark:hover:bg-zinc-200"
                        >
                            Dashboard
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md px-3 py-2 font-medium text-zinc-700 transition hover:bg-zinc-200/70 dark:text-zinc-200 dark:hover:bg-zinc-800"
                        >
                            Entrar
                        </Link>
                        <Link
                            :href="register()"
                            class="inline-flex h-9 items-center justify-center rounded-md bg-zinc-950 px-4 font-medium text-white transition hover:bg-zinc-800 dark:bg-zinc-50 dark:text-zinc-950 dark:hover:bg-zinc-200"
                        >
                            Criar conta
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main>
            <section class="border-b border-zinc-200/80 dark:border-zinc-800">
                <div
                    class="mx-auto grid min-h-[calc(100vh-73px)] w-full max-w-7xl items-center gap-10 px-6 py-12 lg:grid-cols-[1fr_0.9fr] lg:px-8 lg:py-16"
                >
                    <div class="max-w-3xl">
                        <div
                            class="mb-6 inline-flex items-center gap-2 rounded-md border border-teal-200 bg-teal-50 px-3 py-1.5 text-sm font-medium text-teal-800 dark:border-teal-900/70 dark:bg-teal-950/40 dark:text-teal-200"
                        >
                            <ShieldCheck class="size-4" />
                            Plataforma para aplicar simulados online
                        </div>

                        <h1
                            class="max-w-4xl text-4xl font-semibold leading-tight tracking-normal text-zinc-950 sm:text-5xl lg:text-6xl dark:text-white"
                        >
                            Prepare, responda e acompanhe simulados em um só lugar.
                        </h1>

                        <p
                            class="mt-6 max-w-2xl text-base leading-7 text-zinc-600 sm:text-lg dark:text-zinc-300"
                        >
                            Um ambiente simples para publicar avaliações, controlar tentativas e entregar resultados claros para quem está estudando.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <Link
                                :href="$page.props.auth.user ? simuladosIndex() : login()"
                                class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm shadow-teal-950/10 transition hover:bg-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-zinc-950"
                            >
                                {{ $page.props.auth.user ? 'Ver simulados' : 'Entrar para responder' }}
                                <ArrowRight class="size-4" />
                            </Link>
                            <Link
                                :href="$page.props.auth.user ? dashboard() : register()"
                                class="inline-flex h-11 items-center justify-center rounded-md border border-zinc-300 bg-white px-5 text-sm font-semibold text-zinc-900 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50 dark:hover:bg-zinc-800"
                            >
                                {{ $page.props.auth.user ? 'Abrir dashboard' : 'Criar cadastro' }}
                            </Link>
                        </div>

                        <div
                            class="mt-10 grid max-w-xl grid-cols-3 divide-x divide-zinc-200 rounded-md border border-zinc-200 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div
                                v-for="metrica in metricas"
                                :key="metrica.rotulo"
                                class="px-4 py-4"
                            >
                                <div class="text-2xl font-semibold text-zinc-950 dark:text-white">
                                    {{ metrica.valor }}
                                </div>
                                <div class="mt-1 text-xs font-medium uppercase text-zinc-500 dark:text-zinc-400">
                                    {{ metrica.rotulo }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full">
                        <div
                            class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-xl shadow-zinc-950/5 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20"
                        >
                            <div
                                class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-4 dark:border-zinc-800"
                            >
                                <div>
                                    <p class="text-sm font-semibold text-zinc-950 dark:text-white">
                                        Simulado de conhecimentos gerais
                                    </p>
                                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                        Questão 6 de 10
                                    </p>
                                </div>
                                <div
                                    class="inline-flex items-center gap-2 rounded-md bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-900 dark:bg-amber-400/15 dark:text-amber-200"
                                >
                                    <Clock3 class="size-4" />
                                    12:48
                                </div>
                            </div>

                            <div class="space-y-5 p-5">
                                <div>
                                    <div class="h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                                        <div class="h-full w-3/5 rounded-full bg-teal-600" />
                                    </div>
                                </div>

                                <div class="rounded-md border border-zinc-200 p-4 dark:border-zinc-800">
                                    <p class="text-sm font-medium text-zinc-950 dark:text-white">
                                        Qual alternativa apresenta a melhor estratégia antes de iniciar uma prova objetiva?
                                    </p>
                                </div>

                                <div class="grid gap-3">
                                    <div
                                        class="flex items-center gap-3 rounded-md border border-teal-300 bg-teal-50 p-3 text-sm text-teal-950 dark:border-teal-700 dark:bg-teal-950/50 dark:text-teal-100"
                                    >
                                        <CheckCircle2 class="size-5 shrink-0" />
                                        Ler o enunciado com atenção e controlar o tempo.
                                    </div>
                                    <div
                                        class="rounded-md border border-zinc-200 p-3 text-sm text-zinc-600 dark:border-zinc-800 dark:text-zinc-300"
                                    >
                                        Responder todas as questões sem revisar.
                                    </div>
                                    <div
                                        class="rounded-md border border-zinc-200 p-3 text-sm text-zinc-600 dark:border-zinc-800 dark:text-zinc-300"
                                    >
                                        Ignorar o limite de tentativas.
                                    </div>
                                </div>

                                <div
                                    class="grid gap-3 border-t border-zinc-200 pt-5 sm:grid-cols-3 dark:border-zinc-800"
                                >
                                    <div class="rounded-md bg-sky-50 p-3 dark:bg-sky-950/40">
                                        <p class="text-xs text-sky-700 dark:text-sky-200">
                                            Acertos
                                        </p>
                                        <p class="mt-1 text-xl font-semibold text-sky-950 dark:text-white">
                                            8
                                        </p>
                                    </div>
                                    <div class="rounded-md bg-rose-50 p-3 dark:bg-rose-950/40">
                                        <p class="text-xs text-rose-700 dark:text-rose-200">
                                            Erros
                                        </p>
                                        <p class="mt-1 text-xl font-semibold text-rose-950 dark:text-white">
                                            2
                                        </p>
                                    </div>
                                    <div class="rounded-md bg-emerald-50 p-3 dark:bg-emerald-950/40">
                                        <p class="text-xs text-emerald-700 dark:text-emerald-200">
                                            Nota
                                        </p>
                                        <p class="mt-1 text-xl font-semibold text-emerald-950 dark:text-white">
                                            8.0
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-12 dark:bg-zinc-950">
                <div class="mx-auto w-full max-w-7xl px-6 lg:px-8">
                    <div class="grid gap-4 md:grid-cols-3">
                        <div
                            v-for="etapa in etapas"
                            :key="etapa.titulo"
                            class="rounded-lg border border-zinc-200 bg-zinc-50 p-5 dark:border-zinc-800 dark:bg-zinc-900/70"
                        >
                            <component
                                :is="etapa.icon"
                                class="size-5 text-teal-700 dark:text-teal-300"
                            />
                            <h2 class="mt-4 text-base font-semibold text-zinc-950 dark:text-white">
                                {{ etapa.titulo }}
                            </h2>
                            <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-300">
                                {{ etapa.descricao }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
