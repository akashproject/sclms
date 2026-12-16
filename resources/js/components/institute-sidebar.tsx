import { Link, usePage } from '@inertiajs/react';
import {
    BookOpen,
    Building,
    GraduationCap,
    LayoutGrid,
    PlusCircle,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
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
import type { NavItem } from '@/types';
import instituteRoutes from '@/routes/institute';

export function InstituteSidebar() {
    const { props } = usePage();
    const institute = typeof props.institute === 'string'
        ? props.institute
        : (props.institute as any)?.subdomain || window.location.pathname.split('/')[2] || '';

    const dashboardUrl = institute ? instituteRoutes.dashboard(institute).url : '/';
    const coursesUrl = institute ? `/institutes/${institute}/courses` : '#';
    const addCourseUrl = institute ? `/institutes/${institute}/add-course` : '#';
    const teachersUrl = institute ? `/institutes/${institute}/teachers` : '#';
    const studentsUrl = institute ? `/institutes/${institute}/students` : '#';

    const instituteNavItems: NavItem[] = [
        {
            title: 'Institute Dashboard',
            href: dashboardUrl,
            icon: LayoutGrid,
        },
        {
            title: 'Courses',
            href: coursesUrl,
            icon: BookOpen,
        },
        {
            title: 'Add Course',
            href: addCourseUrl,
            icon: PlusCircle,
        },
        {
            title: 'Teachers',
            href: teachersUrl,
            icon: Users,
        },
        {
            title: 'Students',
            href: studentsUrl,
            icon: GraduationCap,
        },
    ];

    const footerNavItems: NavItem[] = [
        {
            title: 'Institute Portal',
            href: dashboardUrl,
            icon: Building,
        },
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboardUrl} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={instituteNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
