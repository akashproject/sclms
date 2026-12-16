import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { AdminKpiGrid } from '@/components/admin/admin-kpi-grid';
import { AdminChartsGrid } from '@/components/admin/admin-charts-grid';
import { SubscribersDataGrid } from '@/components/admin/subscribers-data-grid';
import { UsersDataGrid } from '@/components/admin/users-data-grid';
import { ActivityFeedGrid } from '@/components/admin/activity-feed-grid';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Activity,
    Bell,
    Download,
    Filter,
    Plus,
    RefreshCw,
    Search,
    ShieldCheck,
    Sparkles,
} from 'lucide-react';
import { dashboard } from '@/routes';

export default function AdminDashboard() {
    const [isRefreshing, setIsRefreshing] = useState(false);
    const [globalSearch, setGlobalSearch] = useState('');

    const handleRefresh = () => {
        setIsRefreshing(true);
        setTimeout(() => setIsRefreshing(false), 800);
    };

    return (
        <AppLayout
            breadcrumbs={[
                {
                    title: 'Admin Portal',
                    href: '/administrator/dashboard',
                },
                {
                    title: 'Overview Dashboard 1',
                    href: '/administrator/dashboard',
                },
            ]}
        >
            <Head title="Admin Dashboard | LearnersMall" />

            <div className="flex flex-col gap-6 p-4 md:p-6">
                {/* Header Action Bar */}
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-sidebar-border/50 pb-4">
                    <div>
                        <div className="flex items-center gap-2">
                            <h1 className="text-2xl font-bold tracking-tight text-foreground">
                                Executive Admin Dashboard
                            </h1>
                            <span className="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                <span className="size-1.5 rounded-full bg-emerald-500 animate-pulse" />
                                Live System Operational
                            </span>
                        </div>
                        <p className="mt-1 text-xs text-muted-foreground">
                            Real-time platform metrics, subscriber analytics, and user access controls
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        <Button
                            variant="outline"
                            size="sm"
                            onClick={handleRefresh}
                            className="h-9 gap-1.5 text-xs"
                        >
                            <RefreshCw className={`size-3.5 ${isRefreshing ? 'animate-spin' : ''}`} />
                            Refresh
                        </Button>

                        <Button variant="outline" size="sm" className="h-9 gap-1.5 text-xs">
                            <Download className="size-3.5" />
                            Export PDF/CSV
                        </Button>

                        <Button size="sm" className="h-9 gap-1.5 text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs">
                            <Plus className="size-3.5" />
                            New Subscriber
                        </Button>
                    </div>
                </div>

                {/* Section 1: KPI Overview Stat Cards */}
                <AdminKpiGrid />

                {/* Section 2: Interactive Monthly Growth & System Usage Charts Grid */}
                <AdminChartsGrid />

                {/* Section 3: Subscribers Data Grid */}
                <SubscribersDataGrid />

                {/* Section 4: Users Data Grid & Activity Feed Grid */}
                <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div className="lg:col-span-2">
                        <UsersDataGrid />
                    </div>
                    <div>
                        <ActivityFeedGrid />
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
