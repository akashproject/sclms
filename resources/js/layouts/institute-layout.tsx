import React from 'react';
import { usePage } from '@inertiajs/react';
import { AppContent } from '@/components/app-content';
import { AppShell } from '@/components/app-shell';
import { InstituteSidebar } from '@/components/institute-sidebar';
import { AppSidebarHeader } from '@/components/app-sidebar-header';
import type { BreadcrumbItem } from '@/types';
import instituteRoutes from '@/routes/institute';

interface InstituteLayoutProps {
    children: React.ReactNode;
    breadcrumbs?: BreadcrumbItem[];
}

export default function InstituteLayout({ children, breadcrumbs }: InstituteLayoutProps) {
    const { props } = usePage();
    const institute = typeof props.institute === 'string'
        ? props.institute
        : (props.institute as any)?.subdomain || window.location.pathname.split('/')[2] || '';

    const defaultBreadcrumbs: BreadcrumbItem[] = breadcrumbs || [
        {
            title: 'Institute Admin',
            href: institute ? instituteRoutes.dashboard(institute).url : '#',
        },
    ];

    return (
        <AppShell variant="sidebar">
            <InstituteSidebar />
            <AppContent variant="sidebar" className="overflow-x-hidden p-4 md:p-6">
                <AppSidebarHeader breadcrumbs={defaultBreadcrumbs} />
                {children}
            </AppContent>
        </AppShell>
    );
}
