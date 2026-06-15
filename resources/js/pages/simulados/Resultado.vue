<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, RotateCcw, XCircle } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import { responder } from '@/routes/simulados';

type Tentativa = {
    id: number;
    simulado: {
        id: number;
        nome: string;
        assunto: string;
    };
    data_inicio: string;
    data_fim: string | null;
    acertos: number;
    erros: number;
    nota: string;
};

defineProps<{
    tentativa: Tentativa;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Resultado',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head :title="`Resultado ${tentativa.simulado.nome}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading
                title="Resultado do simulado"
                :description="tentativa.simulado.nome"
            />

            <Button as-child variant="outline">
                <Link :href="dashboard()">
                    <ArrowLeft />
                    Voltar
                </Link>
            </Button>
        </div>

        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 md:grid-cols-4 dark:border-sidebar-border"
        >
            <div>
                <div class="text-sm text-muted-foreground">Nota</div>
                <div class="mt-1 text-2xl font-semibold">
                    {{ tentativa.nota }}
                </div>
            </div>
            <div>
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <CheckCircle2 class="size-4 text-green-600" />
                    Acertos
                </div>
                <div class="mt-1 font-medium">{{ tentativa.acertos }}</div>
            </div>
            <div>
                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                    <XCircle class="size-4 text-red-600" />
                    Erros
                </div>
                <div class="mt-1 font-medium">{{ tentativa.erros }}</div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Finalizado em</div>
                <div class="mt-1 font-medium">{{ tentativa.data_fim }}</div>
            </div>
        </section>

        <div class="flex flex-wrap gap-3">
            <Button as-child>
                <Link :href="responder(tentativa.simulado.id)">
                    <RotateCcw />
                    Responder novamente
                </Link>
            </Button>
        </div>
    </div>
</template>
