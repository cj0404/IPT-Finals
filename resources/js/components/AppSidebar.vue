<script setup lang="ts">
import { type SharedData } from '@/types';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { CalendarDays, ClipboardList, LayoutGrid, PieChart, Stethoscope, UserRound, Users } from 'lucide-vue-next';
import { computed } from 'vue';
import AppLogo from './AppLogo.vue';

const page = usePage<SharedData>();
const user = computed(() => page.props.auth.user);

const mainNavItems = computed<NavItem[]>(() => {
    if (user.value.role === 'admin') {
        return [
            { title: 'Dashboard', href: route('admin.dashboard'), icon: LayoutGrid },
            { title: 'Doctors', href: route('admin.doctors.index'), icon: Stethoscope },
            { title: 'Patients', href: route('admin.patients.index'), icon: Users },
            { title: 'Appointments', href: route('admin.appointments.index'), icon: CalendarDays },
            { title: 'Reports', href: route('admin.reports.index'), icon: PieChart },
        ];
    }

    if (user.value.role === 'doctor') {
        return [
            { title: 'Dashboard', href: route('doctor.dashboard'), icon: LayoutGrid },
            { title: 'Appointments', href: route('doctor.appointments.index'), icon: CalendarDays },
            { title: 'Schedules', href: route('doctor.schedules.index'), icon: ClipboardList },
            { title: 'Profile', href: route('doctor.profile.edit'), icon: UserRound },
        ];
    }

    return [
        { title: 'Dashboard', href: route('patient.dashboard'), icon: LayoutGrid },
        { title: 'Appointments', href: route('patient.appointments.index'), icon: CalendarDays },
        { title: 'Profile', href: route('patient.profile.edit'), icon: UserRound },
    ];
});

const footerNavItems: NavItem[] = [
    { title: 'Mailtrap setup', href: 'https://mailtrap.io/', icon: PieChart },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
