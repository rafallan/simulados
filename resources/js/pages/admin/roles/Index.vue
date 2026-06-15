<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Pencil, Plus, ShieldCheck, Trash2 } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

type NamedItem = {
    id: number;
    name: string;
};

type RoleListItem = {
    id: number;
    name: string;
    guard_name: string;
    users_count: number | null;
    permissions: NamedItem[];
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
    roles: Paginated<RoleListItem>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Papéis',
                href: '/admin/roles',
            },
        ],
    },
});
</script>

<template>
    <Head title="Papéis" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading title="Papéis" description="Gerencie grupos de acesso." />

            <Button as-child>
                <Link href="/admin/roles/create">
                    <Plus />
                    Novo papel
                </Link>
            </Button>
        </div>

        <div
            class="overflow-hidden rounded-lg border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nome</th>
                        <th class="px-4 py-3 font-medium">Permissões</th>
                        <th class="px-4 py-3 font-medium">Usuários</th>
                        <th class="px-4 py-3 font-medium">Criado em</th>
                        <th class="px-4 py-3 text-right font-medium">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="roles.data.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nenhum papel cadastrado.
                        </td>
                    </tr>
                    <tr v-for="role in roles.data" :key="role.id" class="bg-background">
                        <td class="px-4 py-3 font-medium">{{ role.name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="permission in role.permissions"
                                    :key="permission.id"
                                    variant="secondary"
                                >
                                    {{ permission.name }}
                                </Badge>
                                <span
                                    v-if="role.permissions.length === 0"
                                    class="text-muted-foreground"
                                >
                                    Sem permissões
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ role.users_count ?? 0 }}</td>
                        <td class="px-4 py-3">{{ role.created_at }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link :href="`/admin/roles/${role.id}/edit`" title="Editar">
                                        <Pencil />
                                    </Link>
                                </Button>
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link
                                        :href="`/admin/roles/${role.id}`"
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
            <div v-if="roles.total > 0">
                Exibindo {{ roles.from }}-{{ roles.to }} de {{ roles.total }}
            </div>
            <div v-else class="flex items-center gap-2">
                <ShieldCheck class="size-4" />
                Sem registros
            </div>

            <div class="flex gap-2">
                <Button as-child size="sm" variant="outline" :disabled="!roles.prev_page_url">
                    <Link :href="roles.prev_page_url ?? '#'" :preserve-scroll="true">
                        Anterior
                    </Link>
                </Button>
                <Button as-child size="sm" variant="outline" :disabled="!roles.next_page_url">
                    <Link :href="roles.next_page_url ?? '#'" :preserve-scroll="true">
                        Próxima
                    </Link>
                </Button>
            </div>
        </div>
    </div>
</template>
