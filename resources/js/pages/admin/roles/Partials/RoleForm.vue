<script setup lang="ts">
import { Form, Link } from '@inertiajs/vue3';
import { Save, X } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Option = {
    id: number;
    name: string;
};

type RoleInput = {
    name: string;
    permissions: Option[];
};

const props = defineProps<{
    action: {
        action: string;
        method: string;
    };
    permissions: Option[];
    role?: RoleInput;
    submitLabel: string;
}>();

const selectedPermissionIds = new Set(
    props.role?.permissions.map((permission) => permission.id) ?? [],
);
</script>

<template>
    <Form v-bind="action" class="space-y-6" v-slot="{ errors, processing }">
        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
        >
            <div class="grid gap-2">
                <Label for="name">Nome</Label>
                <Input
                    id="name"
                    name="name"
                    :default-value="role?.name"
                    required
                />
                <InputError :message="errors.name" />
            </div>
        </section>

        <section
            class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
        >
            <h2 class="font-medium">Permissões</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <label
                    v-for="permission in permissions"
                    :key="permission.id"
                    class="flex items-center gap-3 text-sm"
                >
                    <input
                        name="permissions[]"
                        type="checkbox"
                        :value="permission.id"
                        :checked="selectedPermissionIds.has(permission.id)"
                        class="size-4"
                    />
                    {{ permission.name }}
                </label>
                <p
                    v-if="permissions.length === 0"
                    class="text-sm text-muted-foreground"
                >
                    Nenhuma permissão cadastrada.
                </p>
            </div>
            <InputError class="mt-3" :message="errors.permissions" />
        </section>

        <div class="flex flex-wrap items-center gap-3">
            <Button :disabled="processing">
                <Save />
                {{ submitLabel }}
            </Button>
            <Button as-child variant="outline">
                <Link href="/admin/roles">
                    <X />
                    Cancelar
                </Link>
            </Button>
        </div>
    </Form>
</template>
