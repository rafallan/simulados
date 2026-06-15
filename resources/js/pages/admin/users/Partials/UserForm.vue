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

type UserInput = {
    name: string;
    email: string;
    roles: Option[];
    permissions: Option[];
};

const props = defineProps<{
    action: {
        action: string;
        method: string;
    };
    roles: Option[];
    permissions: Option[];
    user?: UserInput;
    submitLabel: string;
    requirePassword?: boolean;
}>();

const selectedRoleIds = new Set(props.user?.roles.map((role) => role.id) ?? []);
const selectedPermissionIds = new Set(
    props.user?.permissions.map((permission) => permission.id) ?? [],
);
</script>

<template>
    <Form v-bind="action" class="space-y-6" v-slot="{ errors, processing }">
        <section
            class="grid gap-4 rounded-lg border border-sidebar-border/70 p-4 md:grid-cols-2 dark:border-sidebar-border"
        >
            <div class="grid gap-2">
                <Label for="name">Nome</Label>
                <Input
                    id="name"
                    name="name"
                    :default-value="user?.name"
                    required
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">E-mail</Label>
                <Input
                    id="email"
                    name="email"
                    type="email"
                    :default-value="user?.email"
                    required
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Senha</Label>
                <Input
                    id="password"
                    name="password"
                    type="password"
                    :required="requirePassword"
                    autocomplete="new-password"
                />
                <InputError :message="errors.password" />
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2">
            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <h2 class="font-medium">Papéis</h2>
                <div class="mt-4 grid gap-3">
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
            </div>

            <div
                class="rounded-lg border border-sidebar-border/70 p-4 dark:border-sidebar-border"
            >
                <h2 class="font-medium">Permissões diretas</h2>
                <div class="mt-4 grid gap-3">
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
            </div>
        </section>

        <div class="flex flex-wrap items-center gap-3">
            <Button :disabled="processing">
                <Save />
                {{ submitLabel }}
            </Button>
            <Button as-child variant="outline">
                <Link href="/admin/users">
                    <X />
                    Cancelar
                </Link>
            </Button>
        </div>
    </Form>
</template>
