<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, RotateCcw, Send, XCircle } from '@lucide/vue';
import SimuladoRespostaController from '@/actions/App/Http/Controllers/SimuladoRespostaController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { routeForm } from '@/lib/routeForm';
import { dashboard } from '@/routes';
import { responder } from '@/routes/simulados';

type Resposta = {
    id: number;
    texto: string;
    ordem: number;
    correta: boolean | null;
    selecionada: boolean;
};

type Pergunta = {
    id: number;
    enunciado: string;
    explicacao: string | null;
    ordem: number;
    acertou: boolean | null;
    resposta_selecionada_id: number | null;
    respostas: Resposta[];
};

type Simulado = {
    id: number;
    nome: string;
    assunto: string;
    descricao: string | null;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    tentativas_usuario_count: number;
    tentativas_restantes: number;
    perguntas: Pergunta[];
};

type Resultado = {
    id: number;
    acertos: number;
    erros: number;
    nota: string;
    data_inicio: string;
    data_fim: string | null;
};

defineProps<{
    simulado: Simulado;
    dataInicio: string;
    resultado: Resultado | null;
}>();

const answerLetter = (index: number): string => String.fromCharCode(65 + index);

const respostaClass = (resposta: Resposta): string => {
    if (resposta.correta === true) {
        return 'border-green-600/60 bg-green-50 text-green-950 dark:bg-green-950/20 dark:text-green-100';
    }

    if (resposta.selecionada && resposta.correta === false) {
        return 'border-red-600/60 bg-red-50 text-red-950 dark:bg-red-950/20 dark:text-red-100';
    }

    return 'border-sidebar-border/70 dark:border-sidebar-border';
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Responder simulado',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head :title="`Responder ${simulado.nome}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading :title="simulado.nome" :description="simulado.assunto" />

            <Button as-child variant="outline">
                <Link :href="dashboard()">
                    <ArrowLeft />
                    Voltar
                </Link>
            </Button>
        </div>

        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 md:grid-cols-3 dark:border-sidebar-border"
        >
            <div>
                <div class="text-sm text-muted-foreground">Perguntas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.quantidade_perguntas }}
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Alternativas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.quantidade_respostas_por_pergunta }} por pergunta
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Tentativas</div>
                <div class="mt-1 font-medium">
                    {{ simulado.tentativas_usuario_count }}/{{
                        simulado.limite_tentativas_por_usuario
                    }}
                </div>
            </div>
            <div>
                <div class="text-sm text-muted-foreground">Nota</div>
                <div class="mt-1 font-medium">
                    {{ resultado ? resultado.nota : '0 a 10' }}
                </div>
            </div>
            <template v-if="resultado">
                <div>
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <CheckCircle2 class="size-4 text-green-600" />
                        Acertos
                    </div>
                    <div class="mt-1 font-medium">{{ resultado.acertos }}</div>
                </div>
                <div>
                    <div class="flex items-center gap-2 text-sm text-muted-foreground">
                        <XCircle class="size-4 text-red-600" />
                        Erros
                    </div>
                    <div class="mt-1 font-medium">{{ resultado.erros }}</div>
                </div>
                <div>
                    <div class="text-sm text-muted-foreground">Finalizado em</div>
                    <div class="mt-1 font-medium">{{ resultado.data_fim }}</div>
                </div>
            </template>
            <p v-if="simulado.descricao" class="md:col-span-3">
                {{ simulado.descricao }}
            </p>
        </section>

        <Form
            v-bind="routeForm(SimuladoRespostaController.store(simulado.id))"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <input type="hidden" name="data_inicio" :value="dataInicio" />

            <article
                v-for="pergunta in simulado.perguntas"
                :key="pergunta.id"
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="mb-4">
                    <div class="flex flex-wrap items-center gap-2 text-sm text-muted-foreground">
                        <span>Pergunta {{ pergunta.ordem }}</span>
                        <span
                            v-if="resultado && pergunta.acertou"
                            class="inline-flex items-center gap-1 text-green-600"
                        >
                            <CheckCircle2 class="size-4" />
                            Acertou
                        </span>
                        <span
                            v-else-if="resultado"
                            class="inline-flex items-center gap-1 text-red-600"
                        >
                            <XCircle class="size-4" />
                            Errou
                        </span>
                    </div>
                    <h2 class="mt-1 text-base font-medium whitespace-pre-wrap">
                        {{ pergunta.enunciado }}
                    </h2>
                </div>

                <div class="grid gap-2">
                    <label
                        v-for="(resposta, respostaIndex) in pergunta.respostas"
                        :key="resposta.id"
                        class="flex items-start gap-3 rounded-md border p-3 transition-colors"
                        :class="[
                            respostaClass(resposta),
                            resultado ? '' : 'cursor-pointer hover:bg-muted/50',
                        ]"
                    >
                        <input
                            type="radio"
                            :name="`respostas[${pergunta.id}]`"
                            :value="resposta.id"
                            class="mt-1 size-4"
                            required
                            :checked="resposta.selecionada"
                            :disabled="resultado !== null"
                        />
                        <span class="font-medium">
                            {{ answerLetter(respostaIndex) }}
                        </span>
                        <span class="flex-1 whitespace-pre-wrap">
                            {{ resposta.texto }}
                        </span>
                        <CheckCircle2
                            v-if="resultado && resposta.correta"
                            class="mt-0.5 size-4 text-green-600"
                        />
                        <XCircle
                            v-else-if="resultado && resposta.selecionada"
                            class="mt-0.5 size-4 text-red-600"
                        />
                    </label>
                </div>

                <div
                    v-if="resultado && pergunta.acertou === false && pergunta.explicacao"
                    class="mt-4 rounded-md border border-red-600/30 bg-red-50 p-3 text-sm text-red-950 dark:bg-red-950/20 dark:text-red-100"
                >
                    <div class="font-medium">Observação</div>
                    <p class="mt-1 whitespace-pre-wrap">{{ pergunta.explicacao }}</p>
                </div>

                <InputError
                    class="mt-3"
                    :message="errors[`respostas.${pergunta.id}`]"
                />
            </article>

            <InputError :message="errors.respostas" />
            <InputError :message="errors.data_inicio" />

            <div v-if="!resultado" class="flex flex-wrap items-center gap-3">
                <Button :disabled="processing">
                    <Send />
                    Finalizar simulado
                </Button>

                <Button as-child variant="outline">
                    <Link :href="responder(simulado.id)">Reiniciar marcações</Link>
                </Button>
            </div>
            <div v-else class="flex flex-wrap items-center gap-3">
                <Button v-if="simulado.tentativas_restantes > 0" as-child>
                    <Link :href="responder(simulado.id)">
                        <RotateCcw />
                        Responder novamente
                    </Link>
                </Button>
                <Button v-else as-child variant="outline">
                    <Link href="/simulados">Voltar aos simulados</Link>
                </Button>
            </div>
        </Form>
    </div>
</template>
