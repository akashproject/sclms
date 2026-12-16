import { Activity, ArrowUpRight, CreditCard, TrendingUp, Users, Zap } from 'lucide-react';
import { Card, CardContent } from '@/components/ui/card';

export interface KpiStat {
    id: string;
    title: string;
    value: string;
    change: string;
    isPositive: boolean;
    subtext: string;
    icon: 'users' | 'subscribers' | 'revenue' | 'usage';
}

const defaultStats: KpiStat[] = [
    {
        id: '1',
        title: 'Total Registered Users',
        value: '14,892',
        change: '+14.2%',
        isPositive: true,
        subtext: 'vs. 13,038 last month',
        icon: 'users',
    },
    {
        id: '2',
        title: 'Active Subscribers',
        value: '3,840',
        change: '+8.6%',
        isPositive: true,
        subtext: '78.4% conversion rate',
        icon: 'subscribers',
    },
    {
        id: '3',
        title: 'Monthly Revenue (MRR)',
        value: '$68,450',
        change: '+22.4%',
        isPositive: true,
        subtext: '$820.00 ARPU average',
        icon: 'revenue',
    },
    {
        id: '4',
        title: 'System & API Usage',
        value: '2.84M',
        change: '99.98%',
        isPositive: true,
        subtext: 'Avg response time: 38ms',
        icon: 'usage',
    },
];

export function AdminKpiGrid({ stats = defaultStats }: { stats?: KpiStat[] }) {
    const getIcon = (type: KpiStat['icon']) => {
        switch (type) {
            case 'users':
                return <Users className="size-5 text-indigo-500" />;
            case 'subscribers':
                return <CreditCard className="size-5 text-emerald-500" />;
            case 'revenue':
                return <TrendingUp className="size-5 text-blue-500" />;
            case 'usage':
                return <Activity className="size-5 text-amber-500" />;
            default:
                return <Zap className="size-5 text-indigo-500" />;
        }
    };

    return (
        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {stats.map((stat) => (
                <Card
                    key={stat.id}
                    className="relative overflow-hidden border border-sidebar-border/70 bg-card p-4 transition-all duration-200 hover:border-sidebar-border hover:shadow-sm dark:border-sidebar-border/60"
                >
                    <CardContent className="p-0">
                        <div className="flex items-center justify-between">
                            <span className="text-xs font-medium text-muted-foreground uppercase tracking-wider">
                                {stat.title}
                            </span>
                            <div className="flex size-9 items-center justify-center rounded-lg bg-neutral-100 dark:bg-neutral-800/80">
                                {getIcon(stat.icon)}
                            </div>
                        </div>

                        <div className="mt-3 flex items-baseline justify-between">
                            <span className="text-2xl font-bold tracking-tight text-foreground">
                                {stat.value}
                            </span>
                            <span
                                className={`inline-flex items-center gap-0.5 text-xs font-semibold ${
                                    stat.isPositive
                                        ? 'text-emerald-600 dark:text-emerald-400'
                                        : 'text-rose-600 dark:text-rose-400'
                                }`}
                            >
                                {stat.change}
                                <ArrowUpRight className="size-3.5" />
                            </span>
                        </div>

                        <p className="mt-1 text-xs text-muted-foreground">
                            {stat.subtext}
                        </p>
                    </CardContent>
                </Card>
            ))}
        </div>
    );
}
