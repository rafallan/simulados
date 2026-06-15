<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import UserForm from './Partials/UserForm.vue';

type Option = {
    id: number;
    name: string;
};

type User = {
    id: number;
    name: string;
    email: string;
    roles: Option[];
    permissions: Option[];
};

const props = defineProps<{
    user: User;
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
                title: 'Editar',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head :title="`Editar ${user.name}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Editar usuário" :description="user.email" />

        <UserForm
            :action="{ action: `/admin/users/${props.user.id}`, method: 'put' }"
            :roles="roles"
            :permissions="permissions"
            :user="user"
            submit-label="Atualizar usuário"
        />
    </div>
</template>
