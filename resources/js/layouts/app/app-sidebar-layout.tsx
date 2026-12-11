import {
    ClipboardCheck,
    LayoutDashboard,
    Users,
    Wheat,
    Warehouse,
} from 'lucide-react';

import { NavMain } from '@/components/nav-main';
import {
    Sidebar,
    SidebarContent,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

const navigationItems = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutDashboard,
    },
    {
        title: 'Farmer Management',
        href: '/farmers',
        icon: Users,
    },
    {
        title: 'Grain Deposits',
        href: '/grain-deposits',
        icon: Wheat,
    },
    {
        title: 'Silo Bins',
        href: '/silo-bins',
        icon: Warehouse,
    },
    {
        title: 'Quality Inspections',
        href: '/quality-inspections',
        icon: ClipboardCheck,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <a href="/dashboard">
                                <Wheat className="h-5 w-5" />
                                <span>Grain Silo System</span>
                            </a>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={navigationItems} />
            </SidebarContent>
        </Sidebar>
    );
}
