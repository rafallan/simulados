<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import PermissionForm from './Partials/PermissionForm.vue';

type Option = {
    id: number;
    name: string;
};

type Permission = {
    id: number;
    name: string;
    roles: Option[];
};

const props = defineProps<{
    permission: Permission;
    roles: Option[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Permissões',
                href: '/admin/permissions',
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
    <Head :title="`Editar ${permission.name}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Editar permissão" :description="permission.name" />

        <PermissionForm
            :action="{
                action: `/admin/permissions/${props.permission.id}`,
                method: 'put',
            }"
            :roles="roles"
            :permission="permission"
            submit-label="Atualizar permissão"
        />
    </div>
</template>
