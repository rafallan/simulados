<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import PermissionForm from './Partials/PermissionForm.vue';

type Option = {
    id: number;
    name: string;
};

defineProps<{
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
                title: 'Nova permissão',
                href: '#',
            },
        ],
    },
});
</script>

<template>
    <Head title="Nova permissão" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <Heading title="Nova permissão" description="Defina uma ação liberável." />

        <PermissionForm
            :action="{ action: '/admin/permissions', method: 'post' }"
            :roles="roles"
            submit-label="Salvar permissão"
        />
    </div>
</template>
