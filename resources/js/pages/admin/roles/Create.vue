<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import RoleForm from './Partials/RoleForm.vue';

type Option = {
    id: number;
    name: string;
};

defineProps<{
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
                title: 'Novo papel',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head title="Novo papel" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Novo papel" description="Defina permissões do grupo." />

        <RoleForm
            :action="{ action: '/admin/roles', method: 'post' }"
            :permissions="permissions"
            submit-label="Salvar papel"
        />
    </div>
</template>
