<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import { Save, X } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/admin/simulados';

type StatusOption = {
    value: string;
    label: string;
};

type RespostaInput = {
    texto: string;
};

type PerguntaInput = {
    enunciado: string;
    explicacao: string;
    resposta_correta: number;
    respostas: RespostaInput[];
};

type SimuladoInput = {
    nome: string;
    assunto: string;
    descricao: string | null;
    quantidade_perguntas: number;
    quantidade_respostas_por_pergunta: number;
    limite_tentativas_por_usuario: number;
    status: string;
    perguntas: PerguntaInput[];
};

const props = defineProps<{
    action: {
        action: string;
        method: string;
    };
    statusOptions: StatusOption[];
    simulado?: SimuladoInput;
    submitLabel: string;
}>();

const quantidadePerguntas = ref(props.simulado?.quantidade_perguntas ?? 1);
const quantidadeRespostasPorPergunta = ref(
    props.simulado?.quantidade_respostas_por_pergunta ?? 4,
);

const emptyResposta = (): RespostaInput => ({
    texto: '',
});

const emptyPergunta = (quantidadeRespostas: number): PerguntaInput => ({
    enunciado: '',
    explicacao: '',
    resposta_correta: 0,
    respostas: Array.from({ length: quantidadeRespostas }, emptyResposta),
});

const normalizePerguntas = (): PerguntaInput[] => {
    const quantidadePerguntasNormalizada = Math.max(
        1,
        Number(quantidadePerguntas.value) || 1,
    );
    const quantidadeRespostasNormalizada = Math.min(
        5,
        Math.max(3, Number(quantidadeRespostasPorPergunta.value) || 3),
    );

    quantidadePerguntas.value = quantidadePerguntasNormalizada;
    quantidadeRespostasPorPergunta.value = quantidadeRespostasNormalizada;

    return Array.from({ length: quantidadePerguntasNormalizada }, (_, index) => {
        const pergunta =
            perguntas.value[index] ?? emptyPergunta(quantidadeRespostasNormalizada);
        const respostas = Array.from(
            { length: quantidadeRespostasNormalizada },
            (_, respostaIndex) => pergunta.respostas[respostaIndex] ?? emptyResposta(),
        );

        return {
            ...pergunta,
            resposta_correta: Math.min(
                pergunta.resposta_correta ?? 0,
                quantidadeRespostasNormalizada - 1,
            ),
            respostas,
        };
    });
};

const perguntas = ref<PerguntaInput[]>(
    props.simulado?.perguntas?.length
        ? props.simulado.perguntas
        : [emptyPergunta(quantidadeRespostasPorPergunta.value)],
);

watch([quantidadePerguntas, quantidadeRespostasPorPergunta], () => {
    perguntas.value = normalizePerguntas();
});

const quantidadeResumo = computed(
    () =>
        `${quantidadePerguntas.value} pergunta${quantidadePerguntas.value === 1 ? '' : 's'} x ${quantidadeRespostasPorPergunta.value} respostas`,
);

const answerLetter = (index: number): string => String.fromCharCode(65 + index);
</script>

<template>
    <Form v-bind="action" class="space-y-6" v-slot="{ errors, processing }">
        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 md:grid-cols-2 dark:border-sidebar-border"
        >
            <div class="grid gap-2">
                <Label for="nome">Nome</Label>
                <Input
                    id="nome"
                    name="nome"
                    :default-value="simulado?.nome"
                    required
                    placeholder="Simulado Laravel Básico"
                />
                <InputError :message="errors.nome" />
            </div>

            <div class="grid gap-2">
                <Label for="assunto">Assunto</Label>
                <Input
                    id="assunto"
                    name="assunto"
                    :default-value="simulado?.assunto"
                    required
                    placeholder="Laravel"
                />
                <InputError :message="errors.assunto" />
            </div>

            <div class="grid gap-2 md:col-span-2">
                <Label for="descricao">Descrição</Label>
                <textarea
                    id="descricao"
                    name="descricao"
                    class="border-input dark:bg-input/30 focus-visible:border-ring focus-visible:ring-ring/50 min-h-24 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                    :value="simulado?.descricao ?? ''"
                    placeholder="Descrição opcional"
                />
                <InputError :message="errors.descricao" />
            </div>

            <div class="grid gap-2">
                <Label for="quantidade_perguntas">Perguntas</Label>
                <Input
                    id="quantidade_perguntas"
                    v-model="quantidadePerguntas"
                    name="quantidade_perguntas"
                    type="number"
                    min="1"
                    required
                />
                <InputError :message="errors.quantidade_perguntas" />
            </div>

            <div class="grid gap-2">
                <Label for="quantidade_respostas_por_pergunta">
                    Respostas por pergunta
                </Label>
                <Input
                    id="quantidade_respostas_por_pergunta"
                    v-model="quantidadeRespostasPorPergunta"
                    name="quantidade_respostas_por_pergunta"
                    type="number"
                    min="3"
                    max="5"
                    required
                />
                <InputError :message="errors.quantidade_respostas_por_pergunta" />
            </div>

            <div class="grid gap-2">
                <Label for="status">Status</Label>
                <select
                    id="status"
                    name="status"
                    class="border-input dark:bg-input/30 focus-visible:border-ring focus-visible:ring-ring/50 h-9 w-full rounded-md border bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                    :value="simulado?.status ?? 'rascunho'"
                    required
                >
                    <option
                        v-for="statusOption in statusOptions"
                        :key="statusOption.value"
                        :value="statusOption.value"
                    >
                        {{ statusOption.label }}
                    </option>
                </select>
                <InputError :message="errors.status" />
            </div>

            <div class="grid gap-2">
                <Label for="limite_tentativas_por_usuario">
                    Tentativas por usuário
                </Label>
                <Input
                    id="limite_tentativas_por_usuario"
                    name="limite_tentativas_por_usuario"
                    type="number"
                    min="1"
                    max="100"
                    :default-value="simulado?.limite_tentativas_por_usuario ?? 1"
                    required
                />
                <InputError :message="errors.limite_tentativas_por_usuario" />
            </div>

            <div class="flex items-end text-sm text-muted-foreground">
                {{ quantidadeResumo }}
            </div>
        </section>

        <section class="space-y-4">
            <div
                v-for="(pergunta, perguntaIndex) in perguntas"
                :key="perguntaIndex"
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <div class="mb-4 flex items-center justify-between gap-4">
                    <h2 class="text-base font-medium">
                        Pergunta {{ perguntaIndex + 1 }}
                    </h2>
                    <span class="text-sm text-muted-foreground">
                        {{ quantidadeRespostasPorPergunta }} alternativas
                    </span>
                </div>

                <div class="grid gap-4">
                    <div class="grid gap-2">
                        <Label :for="`pergunta-${perguntaIndex}-enunciado`">
                            Enunciado
                        </Label>
                        <textarea
                            :id="`pergunta-${perguntaIndex}-enunciado`"
                            v-model="pergunta.enunciado"
                            :name="`perguntas[${perguntaIndex}][enunciado]`"
                            class="border-input dark:bg-input/30 focus-visible:border-ring focus-visible:ring-ring/50 min-h-24 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                            required
                        />
                        <InputError
                            :message="errors[`perguntas.${perguntaIndex}.enunciado`]"
                        />
                    </div>

                    <div class="grid gap-2">
                        <Label :for="`pergunta-${perguntaIndex}-explicacao`">
                            Explicação
                        </Label>
                        <textarea
                            :id="`pergunta-${perguntaIndex}-explicacao`"
                            v-model="pergunta.explicacao"
                            :name="`perguntas[${perguntaIndex}][explicacao]`"
                            class="border-input dark:bg-input/30 focus-visible:border-ring focus-visible:ring-ring/50 min-h-20 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                        />
                        <InputError
                            :message="errors[`perguntas.${perguntaIndex}.explicacao`]"
                        />
                    </div>

                    <div class="grid gap-3">
                        <div
                            v-for="(resposta, respostaIndex) in pergunta.respostas"
                            :key="respostaIndex"
                            class="grid gap-3 rounded-md border border-sidebar-border/70 p-3 md:grid-cols-[2.5rem_1fr] dark:border-sidebar-border"
                        >
                            <label
                                class="flex h-9 items-center justify-center gap-2 rounded-md border border-sidebar-border/70 text-sm font-medium dark:border-sidebar-border"
                            >
                                <input
                                    v-model="pergunta.resposta_correta"
                                    type="radio"
                                    :name="`perguntas[${perguntaIndex}][resposta_correta]`"
                                    :value="respostaIndex"
                                    class="size-4"
                                    required
                                />
                                {{ answerLetter(respostaIndex) }}
                            </label>

                            <div class="grid gap-2">
                                <Input
                                    v-model="resposta.texto"
                                    :name="`perguntas[${perguntaIndex}][respostas][${respostaIndex}][texto]`"
                                    required
                                    :placeholder="`Alternativa ${answerLetter(respostaIndex)}`"
                                />
                                <InputError
                                    :message="
                                        errors[
                                            `perguntas.${perguntaIndex}.respostas.${respostaIndex}.texto`
                                        ]
                                    "
                                />
                            </div>
                        </div>

                        <InputError
                            :message="
                                errors[`perguntas.${perguntaIndex}.resposta_correta`]
                            "
                        />
                        <InputError
                            :message="errors[`perguntas.${perguntaIndex}.respostas`]"
                        />
                    </div>
                </div>
            </div>

            <InputError :message="errors.perguntas" />
        </section>

        <div class="flex flex-wrap items-center gap-3">
            <Button :disabled="processing">
                <Save />
                {{ submitLabel }}
            </Button>

            <Button as-child variant="outline">
                <Link :href="index()">
                    <X />
                    Cancelar
                </Link>
            </Button>
        </div>
    </Form>
</template>
