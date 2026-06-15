<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2, Users } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

type NamedItem = {
    id: number;
    name: string;
};

type UserListItem = {
    id: number;
    name: string;
    email: string;
    roles: NamedItem[];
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
    users: Paginated<UserListItem>;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Usuários',
                href: '/admin/users',
            },
        ],
    },
});
</script>

<template>
    <Head title="Usuários" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <Heading title="Usuários" description="Gerencie contas e acessos." />

            <Button as-child>
                <Link href="/admin/users/create">
                    <Plus />
                    Novo usuário
                </Link>
            </Button>
        </div>

        <div
            class="overflow-hidden rounded-lg border border-sidebar-border/70 dark:border-sidebar-border"
        >
            <table class="w-full min-w-[860px] text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nome</th>
                        <th class="px-4 py-3 font-medium">E-mail</th>
                        <th class="px-4 py-3 font-medium">Papéis</th>
                        <th class="px-4 py-3 font-medium">Permissões diretas</th>
                        <th class="px-4 py-3 font-medium">Criado em</th>
                        <th class="px-4 py-3 text-right font-medium">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-if="users.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-12 text-center text-muted-foreground"
                        >
                            Nenhum usuário cadastrado.
                        </td>
                    </tr>
                    <tr v-for="user in users.data" :key="user.id" class="bg-background">
                        <td class="px-4 py-3 font-medium">{{ user.name }}</td>
                        <td class="px-4 py-3">{{ user.email }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="role in user.roles"
                                    :key="role.id"
                                    variant="secondary"
                                >
                                    {{ role.name }}
                                </Badge>
                                <span
                                    v-if="user.roles.length === 0"
                                    class="text-muted-foreground"
                                >
                                    Sem papel
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            {{ user.permissions.length }}
                        </td>
                        <td class="px-4 py-3">{{ user.created_at }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link :href="`/admin/users/${user.id}/edit`" title="Editar">
                                        <Pencil />
                                    </Link>
                                </Button>
                                <Button as-child size="icon-sm" variant="ghost">
                                    <Link
                                        :href="`/admin/users/${user.id}`"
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
            <div v-if="users.total > 0">
                Exibindo {{ users.from }}-{{ users.to }} de {{ users.total }}
            </div>
            <div v-else class="flex items-center gap-2">
                <Users class="size-4" />
                Sem registros
            </div>

            <div class="flex gap-2">
                <Button as-child size="sm" variant="outline" :disabled="!users.prev_page_url">
                    <Link :href="users.prev_page_url ?? '#'" :preserve-scroll="true">
                        Anterior
                    </Link>
                </Button>
                <Button as-child size="sm" variant="outline" :disabled="!users.next_page_url">
                    <Link :href="users.next_page_url ?? '#'" :preserve-scroll="true">
                        Próxima
                    </Link>
                </Button>
            </div>
        </div>
    </div>
</template>
