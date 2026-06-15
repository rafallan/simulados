<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    BookOpenCheck,
    FileQuestion,
    KeyRound,
    LayoutGrid,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { index as documentacaoIndex } from '@/routes/admin/documentacao';
import { index as permissionsIndex } from '@/routes/admin/permissions';
import { simuladosRespondidos } from '@/routes/admin/relatorios';
import { index as rolesIndex } from '@/routes/admin/roles';
import { index as simuladosIndex } from '@/routes/admin/simulados';
import { index as usersIndex } from '@/routes/admin/users';
import { dashboard } from '@/routes';
import type { Auth, NavItem } from '@/types';

const page = usePage<{
    auth: Auth;
}>();

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Responder simulados',
        href: '/simulados',
        icon: FileQuestion,
    },
]);

const adminNavItems = computed<NavItem[]>(() => {
    if (!page.props.auth.can.manageAccess) {
        return [];
    }

    return [
        {
            title: 'Simulados',
            href: simuladosIndex(),
            icon: FileQuestion,
        },
        {
            title: 'Relatórios',
            href: simuladosRespondidos(),
            icon: BarChart3,
        },
        {
            title: 'Usuários',
            href: usersIndex(),
            icon: Users,
        },
        {
            title: 'Papéis',
            href: rolesIndex(),
            icon: ShieldCheck,
        },
        {
            title: 'Permissões',
            href: permissionsIndex(),
            icon: KeyRound,
        },
    ];
});

const documentationNavItems = computed<NavItem[]>(() => {
    if (!page.props.auth.can.manageAccess) {
        return [];
    }

    return [
        {
            title: 'Documentação',
            href: documentacaoIndex(),
            icon: BookOpenCheck,
        },
    ];
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain label="Área do usuário" :items="mainNavItems" />
            <NavMain
                v-if="adminNavItems.length"
                label="Administração"
                :items="adminNavItems"
            />
            <NavMain
                v-if="documentationNavItems.length"
                label="Regras do Sistema"
                :items="documentationNavItems"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
