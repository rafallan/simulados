<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import RoleForm from './Partials/RoleForm.vue';

type Option = {
    id: number;
    name: string;
};

type Role = {
    id: number;
    name: string;
    permissions: Option[];
};

const props = defineProps<{
    role: Role;
    permissions: Option[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Papéis',
                href: '/admin/roles',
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
    <Head :title="`Editar ${role.name}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Editar papel" :description="role.name" />

        <RoleForm
            :action="{ action: `/admin/roles/${props.role.id}`, method: 'put' }"
            :permissions="permissions"
            :role="role"
            submit-label="Atualizar papel"
        />
    </div>
</template>
