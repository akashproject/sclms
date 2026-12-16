import React, { useState } from 'react';
import {
    Activity,
    ArrowUpRight,
    BarChart3,
    Calendar,
    CheckCircle2,
    Cpu,
    Download,
    Layers,
    TrendingUp,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';

interface MonthlyData {
    month: string;
    revenue: number;
    subscribers: number;
    conversions: number;
}

const defaultMonthlyData: MonthlyData[] = [
    { month: 'Jan', revenue: 32000, subscribers: 1850, conversions: 4.2 },
    { month: 'Feb', revenue: 38500, subscribers: 2100, conversions: 4.8 },
    { month: 'Mar', revenue: 42000, subscribers: 2350, conversions: 5.1 },
    { month: 'Apr', revenue: 45200, subscribers: 2520, conversions: 5.4 },
    { month: 'May', revenue: 49800, subscribers: 2780, conversions: 5.9 },
    { month: 'Jun', revenue: 54000, subscribers: 2950, conversions: 6.2 },
    { month: 'Jul', revenue: 58900, subscribers: 3200, conversions: 6.7 },
    { month: 'Aug', revenue: 61500, subscribers: 3450, conversions: 7.1 },
    { month: 'Sep', revenue: 64200, subscribers: 3620, conversions: 7.3 },
    { month: 'Oct', revenue: 65800, subscribers: 3710, conversions: 7.5 },
    { month: 'Nov', revenue: 67100, subscribers: 3790, conversions: 7.8 },
    { month: 'Dec', revenue: 68450, subscribers: 3840, conversions: 8.2 },
];

const dailyUsageData = [
    { day: 'Mon', activeUsers: 4200, cpuUsage: 34, apiCalls: 180 },
    { day: 'Tue', activeUsers: 4800, cpuUsage: 42, apiCalls: 220 },
    { day: 'Wed', activeUsers: 5600, cpuUsage: 58, apiCalls: 290 },
    { day: 'Thu', activeUsers: 6100, cpuUsage: 64, apiCalls: 340 },
    { day: 'Fri', activeUsers: 5900, cpuUsage: 52, apiCalls: 310 },
    { day: 'Sat', activeUsers: 3800, cpuUsage: 28, apiCalls: 150 },
    { day: 'Sun', activeUsers: 3400, cpuUsage: 24, apiCalls: 130 },
];

const planDistributions = [
    { name: 'Enterprise Plan', percentage: 38, count: '1,459', color: 'bg-indigo-500', mrr: '$32,400' },
    { name: 'Pro Professional', percentage: 42, count: '1,612', color: 'bg-emerald-500', mrr: '$24,180' },
    { name: 'Team Workspace', percentage: 14, count: '537', color: 'bg-blue-500', mrr: '$9,129' },
    { name: 'Starter Tier', percentage: 6, count: '232', color: 'bg-amber-500', mrr: '$2,741' },
];

export function AdminChartsGrid({ data = defaultMonthlyData }: { data?: MonthlyData[] }) {
    const [chartMode, setChartMode] = useState<'revenue' | 'subscribers' | 'conversions'>('revenue');
    const [activeHoverIndex, setActiveHoverIndex] = useState<number | null>(null);

    const maxVal = Math.max(
        ...data.map((d) =>
            chartMode === 'revenue'
                ? d.revenue
                : chartMode === 'subscribers'
                ? d.subscribers
                : d.conversions
        )
    );

    const formatVal = (val: number) => {
        if (chartMode === 'revenue') return `$${(val / 1000).toFixed(1)}k`;
        if (chartMode === 'subscribers') return val.toLocaleString();
        return `${val}%`;
    };

    return (
        <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {/* Main Interactive Chart (2 Columns on lg) */}
            <Card className="border border-sidebar-border/70 bg-card lg:col-span-2">
                <CardHeader className="flex flex-col gap-3 pb-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <CardTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                            <BarChart3 className="size-4 text-indigo-500" />
                            Monthly Growth & Performance
                        </CardTitle>
                        <p className="text-xs text-muted-foreground">
                            Real-time tracking of revenue, total active subscribers, and conversion rates
                        </p>
                    </div>

                    <div className="flex items-center gap-1.5 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800">
                        <button
                            type="button"
                            onClick={() => setChartMode('revenue')}
                            className={`rounded-md px-2.5 py-1 text-xs font-medium transition-all ${
                                chartMode === 'revenue'
                                    ? 'bg-white text-foreground shadow-xs dark:bg-neutral-700 dark:text-white'
                                    : 'text-muted-foreground hover:text-foreground'
                            }`}
                        >
                            Revenue
                        </button>
                        <button
                            type="button"
                            onClick={() => setChartMode('subscribers')}
                            className={`rounded-md px-2.5 py-1 text-xs font-medium transition-all ${
                                chartMode === 'subscribers'
                                    ? 'bg-white text-foreground shadow-xs dark:bg-neutral-700 dark:text-white'
                                    : 'text-muted-foreground hover:text-foreground'
                            }`}
                        >
                            Subscribers
                        </button>
                        <button
                            type="button"
                            onClick={() => setChartMode('conversions')}
                            className={`rounded-md px-2.5 py-1 text-xs font-medium transition-all ${
                                chartMode === 'conversions'
                                    ? 'bg-white text-foreground shadow-xs dark:bg-neutral-700 dark:text-white'
                                    : 'text-muted-foreground hover:text-foreground'
                            }`}
                        >
                            Conversion %
                        </button>
                    </div>
                </CardHeader>

                <CardContent className="pt-4">
                    {/* SVG Visual Bar/Area Chart */}
                    <div className="relative h-64 w-full">
                        {/* Hover Tooltip display */}
                        {activeHoverIndex !== null && (
                            <div className="absolute top-0 right-4 z-10 rounded-md border border-neutral-200 bg-popover px-3 py-1.5 shadow-md dark:border-neutral-700">
                                <p className="text-xs font-semibold text-popover-foreground">
                                    {data[activeHoverIndex].month} Statistics
                                </p>
                                <div className="mt-0.5 text-xs text-muted-foreground space-y-0.5">
                                    <div>Revenue: <span className="font-semibold text-foreground">${data[activeHoverIndex].revenue.toLocaleString()}</span></div>
                                    <div>Subscribers: <span className="font-semibold text-foreground">{data[activeHoverIndex].subscribers.toLocaleString()}</span></div>
                                    <div>Conversion: <span className="font-semibold text-emerald-500">{data[activeHoverIndex].conversions}%</span></div>
                                </div>
                            </div>
                        )}

                        {/* Chart Grid Lines */}
                        <div className="absolute inset-0 flex flex-col justify-between border-b border-sidebar-border/50 text-[10px] text-muted-foreground opacity-60">
                            <div className="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-1">
                                {formatVal(maxVal)}
                            </div>
                            <div className="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-1">
                                {formatVal(maxVal * 0.66)}
                            </div>
                            <div className="border-b border-dashed border-neutral-200 dark:border-neutral-800 pb-1">
                                {formatVal(maxVal * 0.33)}
                            </div>
                            <div>$0</div>
                        </div>

                        {/* Bars Container */}
                        <div className="relative flex h-full items-end justify-between gap-1.5 pt-6 pb-6 px-4">
                            {data.map((item, idx) => {
                                const currentVal =
                                    chartMode === 'revenue'
                                        ? item.revenue
                                        : chartMode === 'subscribers'
                                        ? item.subscribers
                                        : item.conversions;
                                const heightPercent = Math.max(12, (currentVal / maxVal) * 100);
                                const isHovered = activeHoverIndex === idx;

                                return (
                                    <div
                                        key={item.month}
                                        className="group relative flex flex-1 flex-col items-center justify-end h-full cursor-pointer"
                                        onMouseEnter={() => setActiveHoverIndex(idx)}
                                        onMouseLeave={() => setActiveHoverIndex(null)}
                                    >
                                        <div
                                            style={{ height: `${heightPercent}%` }}
                                            className={`w-full max-w-[28px] rounded-t-md transition-all duration-300 ${
                                                isHovered
                                                    ? 'bg-indigo-600 dark:bg-indigo-400 shadow-md scale-105'
                                                    : chartMode === 'revenue'
                                                    ? 'bg-indigo-500/85 dark:bg-indigo-500/70 hover:bg-indigo-600'
                                                    : chartMode === 'subscribers'
                                                    ? 'bg-emerald-500/85 dark:bg-emerald-500/70 hover:bg-emerald-600'
                                                    : 'bg-blue-500/85 dark:bg-blue-500/70 hover:bg-blue-600'
                                            }`}
                                        />
                                        <span className="mt-2 text-[11px] font-medium text-muted-foreground group-hover:text-foreground">
                                            {item.month}
                                        </span>
                                    </div>
                                );
                            })}
                        </div>
                    </div>

                    {/* Footer Summary Bar */}
                    <div className="mt-4 flex flex-wrap items-center justify-between border-t border-sidebar-border/50 pt-3 text-xs text-muted-foreground">
                        <div className="flex items-center gap-4">
                            <span className="flex items-center gap-1.5">
                                <span className="size-2.5 rounded-full bg-indigo-500" />
                                Current Year Target: <strong className="text-foreground">$800k</strong>
                            </span>
                            <span className="flex items-center gap-1.5">
                                <span className="size-2.5 rounded-full bg-emerald-500" />
                                Growth Pace: <strong className="text-emerald-500">+18.4% YoY</strong>
                            </span>
                        </div>
                        <span className="text-muted-foreground text-[11px]">Updated 5 mins ago</span>
                    </div>
                </CardContent>
            </Card>

            {/* Plan Tier Distribution & Usage Column */}
            <div className="flex flex-col gap-6">
                {/* Subscription Tiers Card */}
                <Card className="border border-sidebar-border/70 bg-card">
                    <CardHeader className="pb-3">
                        <CardTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                            <Layers className="size-4 text-emerald-500" />
                            Subscriber Tiers
                        </CardTitle>
                        <p className="text-xs text-muted-foreground">
                            Revenue contribution by subscription tier
                        </p>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        {planDistributions.map((plan) => (
                            <div key={plan.name} className="space-y-1">
                                <div className="flex items-center justify-between text-xs">
                                    <span className="font-medium text-foreground">{plan.name}</span>
                                    <div className="flex items-center gap-2 text-muted-foreground">
                                        <span>{plan.count} subs</span>
                                        <span className="font-semibold text-foreground">{plan.mrr}</span>
                                    </div>
                                </div>
                                <div className="h-2 w-full overflow-hidden rounded-full bg-neutral-100 dark:bg-neutral-800">
                                    <div
                                        className={`h-full rounded-full transition-all duration-500 ${plan.color}`}
                                        style={{ width: `${plan.percentage}%` }}
                                    />
                                </div>
                            </div>
                        ))}

                        <div className="mt-4 rounded-lg bg-neutral-50 p-2.5 dark:bg-neutral-800/60 border border-neutral-200/60 dark:border-neutral-700/60 flex items-center justify-between text-xs">
                            <span className="text-muted-foreground">Highest Growth:</span>
                            <span className="font-semibold text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                <ArrowUpRight className="size-3.5" /> Enterprise (+34% MoM)
                            </span>
                        </div>
                    </CardContent>
                </Card>

                {/* System Usage Line Graph Card */}
                <Card className="border border-sidebar-border/70 bg-card">
                    <CardHeader className="pb-2">
                        <CardTitle className="flex items-center justify-between text-sm font-semibold text-foreground">
                            <span className="flex items-center gap-1.5">
                                <Cpu className="size-4 text-amber-500" />
                                Weekly DAU & System Load
                            </span>
                            <span className="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">
                                <span className="size-1.5 rounded-full bg-emerald-500 animate-pulse" />
                                Healthy
                            </span>
                        </CardTitle>
                    </CardHeader>
                    <CardContent className="pt-2">
                        <div className="space-y-2">
                            {dailyUsageData.map((d) => (
                                <div key={d.day} className="flex items-center text-xs justify-between gap-2">
                                    <span className="w-8 text-muted-foreground font-medium">{d.day}</span>
                                    <div className="flex-1 h-1.5 bg-neutral-100 dark:bg-neutral-800 rounded-full overflow-hidden">
                                        <div
                                            className="h-full bg-amber-500 rounded-full"
                                            style={{ width: `${(d.activeUsers / 7000) * 100}%` }}
                                        />
                                    </div>
                                    <span className="w-14 text-right font-medium text-foreground">{d.activeUsers.toLocaleString()} DAU</span>
                                </div>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
