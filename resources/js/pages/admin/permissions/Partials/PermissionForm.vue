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

type PermissionInput = {
    name: string;
    roles: Option[];
};

const props = defineProps<{
    action: {
        action: string;
        method: string;
    };
    roles: Option[];
    permission?: PermissionInput;
    submitLabel: string;
}>();

const selectedRoleIds = new Set(props.permission?.roles.map((role) => role.id) ?? []);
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
                    :default-value="permission?.name"
                    required
                />
                <InputError :message="errors.name" />
            </div>
        </section>

        <section
            class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
        >
            <h2 class="font-medium">Papéis</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <label
                    v-for="role in roles"
                    :key="role.id"
                    class="flex items-center gap-3 text-sm"
                >
                    <input
                        name="roles[]"
                        type="checkbox"
                        :value="role.id"
                        :checked="selectedRoleIds.has(role.id)"
                        class="size-4"
                    />
                    {{ role.name }}
                </label>
                <p v-if="roles.length === 0" class="text-sm text-muted-foreground">
                    Nenhum papel cadastrado.
                </p>
            </div>
            <InputError class="mt-3" :message="errors.roles" />
        </section>

        <div class="flex flex-wrap items-center gap-3">
            <Button :disabled="processing">
                <Save />
                {{ submitLabel }}
            </Button>
            <Button as-child variant="outline">
                <Link href="/admin/permissions">
                    <X />
                    Cancelar
                </Link>
            </Button>
        </div>
    </Form>
</template>
