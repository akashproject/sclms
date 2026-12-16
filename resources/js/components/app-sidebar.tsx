import { Link, usePage } from '@inertiajs/react';
import {
    Activity,
    BarChart3,
    BookOpen,
    Building2,
    CreditCard,
    FolderGit2,
    LayoutGrid,
    Settings,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { InstituteSidebar } from '@/components/institute-sidebar';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const adminNavItems: NavItem[] = [
    {
        title: 'Admin Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Institutes',
        href: '/administrator/institutes',
        icon: Building2,
    },
    {
        title: 'Users Directory',
        href: '/administrator/users',
        icon: Users,
    },
    {
        title: 'Subscribers & MRR',
        href: dashboard(),
        icon: CreditCard,
    },
    {
        title: 'Monthly Charts',
        href: dashboard(),
        icon: BarChart3,
    },
    {
        title: 'System Activity',
        href: dashboard(),
        icon: Activity,
    },
    {
        title: 'Settings',
        href: '/administrator/settings',
        icon: Settings,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/react-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#react',
        icon: BookOpen,
    },
];

export function AppSidebar() {
    const { url, props } = usePage();
    const isInstituteRoute = url.startsWith('/institutes') || !!props.institute;

    if (isInstituteRoute) {
        return <InstituteSidebar />;
    }

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={adminNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
