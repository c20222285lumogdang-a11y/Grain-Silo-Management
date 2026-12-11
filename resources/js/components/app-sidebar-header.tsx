import { Link } from '@inertiajs/react';
import {
    ClipboardCheck,
    LayoutDashboard,
    Users,
    Wheat,
    Warehouse,
} from 'lucide-react';

import { Breadcrumbs } from '@/components/breadcrumbs';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { type BreadcrumbItem as BreadcrumbItemType } from '@/types';

export function AppSidebarHeader({
    breadcrumbs = [],
}: {
    breadcrumbs?: BreadcrumbItemType[];
}) {
    return (
        <header className="border-sidebar-border/50 flex h-16 shrink-0 items-center gap-2 border-b px-6 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-4">
            <div className="flex items-center gap-2">
                <SidebarTrigger className="-ml-1" />
                <Breadcrumbs breadcrumbs={breadcrumbs} />
            </div>
        </header>
    );
}

export function GrainManagementLinks() {
    const links = [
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

    return (
        <nav className="flex flex-col gap-2 p-2">
            {links.map((item) => {
                const Icon = item.icon;

                return (
                    <Link
                        key={item.title}
                        href={item.href}
                        className="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                    >
                        <Icon className="h-5 w-5" />
                        {item.title}
                    </Link>
                );
            })}
        </nav>
    );
}
