import React from 'react';
import {
    Activity,
    AlertCircle,
    ArrowUpRight,
    CheckCircle2,
    Clock,
    CreditCard,
    Database,
    ShieldCheck,
    UserPlus,
    Zap,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';

export interface ActivityItem {
    id: string;
    title: string;
    description: string;
    timestamp: string;
    type: 'subscription' | 'signup' | 'security' | 'system' | 'payment';
}

const defaultActivities: ActivityItem[] = [
    {
        id: 'ACT-01',
        title: 'Subscription Upgrade',
        description: 'Subscriber Alex Morgan upgraded plan to Enterprise ($299/mo).',
        timestamp: '4 mins ago',
        type: 'subscription',
    },
    {
        id: 'ACT-02',
        title: 'New Account Created',
        description: 'User Michael Scott registered via Google OAuth.',
        timestamp: '18 mins ago',
        type: 'signup',
    },
    {
        id: 'ACT-03',
        title: 'Successful Payment',
        description: 'Received annual renewal payment of $3,588 for TechVenture Inc.',
        timestamp: '42 mins ago',
        type: 'payment',
    },
    {
        id: 'ACT-04',
        title: 'System Automated Backup',
        description: 'PostgreSQL DB snapshot backup finished successfully (4.8 GB).',
        timestamp: '2 hours ago',
        type: 'system',
    },
    {
        id: 'ACT-05',
        title: 'Security Verification',
        description: 'Two-factor authentication enabled by Admin Sarah Connor.',
        timestamp: '4 hours ago',
        type: 'security',
    },
];

export function ActivityFeedGrid({ activities = defaultActivities }: { activities?: ActivityItem[] }) {
    const getIcon = (type: ActivityItem['type']) => {
        switch (type) {
            case 'subscription':
                return <Zap className="size-4 text-amber-500" />;
            case 'signup':
                return <UserPlus className="size-4 text-emerald-500" />;
            case 'payment':
                return <CreditCard className="size-4 text-indigo-500" />;
            case 'system':
                return <Database className="size-4 text-blue-500" />;
            case 'security':
                return <ShieldCheck className="size-4 text-purple-500" />;
        }
    };

    return (
        <Card className="border border-sidebar-border/70 bg-card">
            <CardHeader className="flex flex-row items-center justify-between pb-3">
                <CardTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                    <Activity className="size-4 text-indigo-500" />
                    Live Audit & System Feed
                </CardTitle>
                <Button variant="ghost" size="sm" className="h-7 text-xs text-muted-foreground hover:text-foreground">
                    View All Logs
                </Button>
            </CardHeader>
            <CardContent className="space-y-3">
                {activities.map((act) => (
                    <div
                        key={act.id}
                        className="flex items-start gap-3 rounded-lg border border-neutral-100 p-2.5 transition-colors hover:bg-neutral-50 dark:border-neutral-800/80 dark:hover:bg-neutral-800/50"
                    >
                        <div className="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-neutral-100 dark:bg-neutral-800">
                            {getIcon(act.type)}
                        </div>
                        <div className="flex-1 min-w-0">
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-semibold text-foreground">{act.title}</span>
                                <span className="flex items-center gap-1 text-[10px] text-muted-foreground">
                                    <Clock className="size-3" /> {act.timestamp}
                                </span>
                            </div>
                            <p className="mt-0.5 text-xs text-muted-foreground truncate">{act.description}</p>
                        </div>
                    </div>
                ))}
            </CardContent>
        </Card>
    );
}
