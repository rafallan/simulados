<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import UserForm from './Partials/UserForm.vue';

type Option = {
    id: number;
    name: string;
};

defineProps<{
    roles: Option[];
    permissions: Option[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Usuários',
                href: '/admin/users',
            },
            {
                title: 'Novo usuário',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head title="Novo usuário" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Novo usuário" description="Cadastre conta e acessos." />

        <UserForm
            :action="{ action: '/admin/users', method: 'post' }"
            :roles="roles"
            :permissions="permissions"
            submit-label="Salvar usuário"
            :require-password="true"
        />
    </div>
</template>
