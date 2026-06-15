<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { KeyRound, Pencil, Plus, Trash2 } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

type NamedItem = {
    id: number;
    name: string;
};

type PermissionListItem = {
    id: number;
    name: string;
    guard_name: string;
    roles: NamedItem[];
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
    permissions: Paginated<PermissionListItem>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Permissões',
                href: '/admin/permissions',
            },
        ],
    },
});
</script>

<template>
    <Head title="Permissões" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading title="Permissões" description="Gerencie ações do sistema." />

            <Button as-child>
                <Link href="/admin/permissions/create">
                    <Plus />
                    Nova permissão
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
                        <th class="px-4 py-3 font-medium">Papéis</th>
                        <th class="px-4 py-3 font-medium">Criada em</th>
                        <th class="px-4 py-3 text-right font-medium">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="permissions.data.length === 0">
                        <td
                            colspan="4"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nenhuma permissão cadastrada.
                        </td>
                    </tr>
                    <tr
                        v-for="permission in permissions.data"
                        :key="permission.id"
                        class="bg-background"
                    >
                        <td class="px-4 py-3 font-medium">{{ permission.name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="role in permission.roles"
                                    :key="role.id"
                                    variant="secondary"
                                >
                                    {{ role.name }}
                                </Badge>
                                <span
                                    v-if="permission.roles.length === 0"
                                    class="text-muted-foreground"
                                >
                                    Sem papéis
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ permission.created_at }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link
                                        :href="`/admin/permissions/${permission.id}/edit`"
                                        title="Editar"
                                    >
                                        <Pencil />
                                    </Link>
                                </Button>
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link
                                        :href="`/admin/permissions/${permission.id}`"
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
            <div v-if="permissions.total > 0">
                Exibindo {{ permissions.from }}-{{ permissions.to }} de
                {{ permissions.total }}
            </div>
            <div v-else class="flex items-center gap-2">
                <KeyRound class="size-4" />
                Sem registros
            </div>

            <div class="flex gap-2">
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!permissions.prev_page_url"
                >
                    <Link
                        :href="permissions.prev_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Anterior
                    </Link>
                </Button>
                <Button
                    as-child
                    size="sm"
                    variant="outline"
                    :disabled="!permissions.next_page_url"
                >
                    <Link
                        :href="permissions.next_page_url ?? '#'"
                        :preserve-scroll="true"
                    >
                        Próxima
                    </Link>
                </Button>
            </div>
        </div>
    </div>
</template>
