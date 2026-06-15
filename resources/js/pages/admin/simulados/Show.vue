<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Check, Pencil, PlayCircle, Trash2 } from '@lucide/vue';
import SimuladoController from '@/actions/App/Http/Controllers/Admin/SimuladoController';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { edit, index } from '@/routes/admin/simulados';
import { responder } from '@/routes/simulados';

type Simulado = {
    id: number;
    nome: string;
    assunto: string;
    descricao: string | null;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    status: string;
    status_label: string;
    created_at: string | null;
    updated_at: string | null;
    perguntas: {
        id: number;
        enunciado: string;
        explicacao: string | null;
        ordem: number;
        respostas: {
            id: number;
            texto: string;
            correta: boolean;
            ordem: number;
        }[];
    }[];
};

const props = defineProps<{
    simulado: Simulado;
}>();

const answerLetter = (index: number): string => String.fromCharCode(65 + index);

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Simulados',
                href: index(),
            },
            {
                title: 'Detalhes',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head :title="simulado.nome" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading :title="simulado.nome" :description="simulado.assunto" />

            <div class="flex flex-wrap gap-2">
                <Button as-child variant="outline">
                    <Link :href="index()">
                        <ArrowLeft />
                        Voltar
                    </Link>
                </Button>
                <Button as-child>
                    <Link :href="edit(simulado.id)">
                        <Pencil />
                        Editar
                    </Link>
                </Button>
                <Button v-if="simulado.status === 'publicado'" as-child>
                    <Link :href="responder(simulado.id)">
                        <PlayCircle />
                        Responder
                    </Link>
                </Button>
                <Button as-child variant="destructive">
                    <Link
                        :href="SimuladoController.destroy(props.simulado.id)"
                        method="delete"
                        as="button"
                    >
                        <Trash2 />
                        Excluir
                    </Link>
                </Button>
            </div>
        </div>

        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 md:grid-cols-5 dark:border-sidebar-border"
        >
            <div>
                <div class="text-sm text-muted-foreground">Status</div>
                <Badge class="mt-1">{{ simulado.status_label }}</Badge>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Perguntas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.quantidade_perguntas }}
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Respostas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.quantidade_respostas_por_pergunta }} por pergunta
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Tentativas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.limite_tentativas_por_usuario }} por usuário
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Atualizado em</div>
                <div class="mt-1 font-medium">{{ simulado.updated_at }}</div>
            </div>
            <div v-if="simulado.descricao" class="md:col-span-5">
                <div class="text-sm text-muted-foreground">Descrição</div>
                <p class="mt-1 whitespace-pre-wrap">{{ simulado.descricao }}</p>
            </div>
        </section>

        <section class="space-y-4">
            <article
                v-for="pergunta in simulado.perguntas"
                :key="pergunta.id"
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="mb-4">
                    <div class="text-sm text-muted-foreground">
                        Pergunta {{ pergunta.ordem }}
                    </div>
                    <h2 class="mt-1 text-base font-medium whitespace-pre-wrap">
                        {{ pergunta.enunciado }}
                    </h2>
                </div>

                <div class="grid gap-2">
                    <div
                        v-for="(resposta, respostaIndex) in pergunta.respostas"
                        :key="resposta.id"
                        class="flex items-start gap-3 rounded-md border border-sidebar-border/70 p-3 dark:border-sidebar-border"
                    >
                        <span class="font-medium">
                            {{ answerLetter(respostaIndex) }}
                        </span>
                        <span class="flex-1 whitespace-pre-wrap">
                            {{ resposta.texto }}
                        </span>
                        <Check
                            v-if="resposta.correta"
                            class="size-4 text-green-600"
                        />
                    </div>
                </div>

                <p
                    v-if="pergunta.explicacao"
                    class="mt-4 whitespace-pre-wrap rounded-md bg-muted/50 p-3 text-sm"
                >
                    {{ pergunta.explicacao }}
                </p>
            </article>
        </section>
    </div>
</template>
