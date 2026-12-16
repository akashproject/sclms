import React, { useState } from 'react';
import {
    CheckCircle2,
    Clock,
    CreditCard,
    Download,
    Filter,
    MoreHorizontal,
    Search,
    ShieldAlert,
    UserCheck,
    XCircle,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';

export interface SubscriberItem {
    id: string;
    name: string;
    email: string;
    avatar?: string;
    plan: 'Enterprise' | 'Pro' | 'Team' | 'Starter';
    status: 'Active' | 'Pending' | 'Past Due' | 'Canceled';
    mrr: number;
    billingCycle: 'Monthly' | 'Annual';
    joinedDate: string;
    nextRenewal: string;
}

const defaultSubscribers: SubscriberItem[] = [
    {
        id: 'SUB-9021',
        name: 'Alex Morgan',
        email: 'alex.morgan@acme.inc',
        avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
        plan: 'Enterprise',
        status: 'Active',
        mrr: 299,
        billingCycle: 'Annual',
        joinedDate: 'Jan 15, 2025',
        nextRenewal: 'Jan 15, 2027',
    },
    {
        id: 'SUB-9022',
        name: 'Sophia Chen',
        email: 'sophia.c@techventure.io',
        avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=150&auto=format&fit=crop&q=80',
        plan: 'Pro',
        status: 'Active',
        mrr: 49,
        billingCycle: 'Monthly',
        joinedDate: 'Mar 02, 2025',
        nextRenewal: 'Sep 02, 2026',
    },
    {
        id: 'SUB-9023',
        name: 'Marcus Vance',
        email: 'marcus@nexussolutions.com',
        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
        plan: 'Team',
        status: 'Active',
        mrr: 99,
        billingCycle: 'Monthly',
        joinedDate: 'Nov 18, 2024',
        nextRenewal: 'Aug 18, 2026',
    },
    {
        id: 'SUB-9024',
        name: 'Emma Watson',
        email: 'e.watson@designhub.co',
        avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
        plan: 'Pro',
        status: 'Past Due',
        mrr: 49,
        billingCycle: 'Monthly',
        joinedDate: 'Feb 10, 2025',
        nextRenewal: 'Aug 10, 2026',
    },
    {
        id: 'SUB-9025',
        name: 'David Miller',
        email: 'david.miller@globalnet.com',
        avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&auto=format&fit=crop&q=80',
        plan: 'Starter',
        status: 'Pending',
        mrr: 19,
        billingCycle: 'Monthly',
        joinedDate: 'Jul 28, 2026',
        nextRenewal: 'Aug 28, 2026',
    },
    {
        id: 'SUB-9026',
        name: 'Rachel Green',
        email: 'rachel.g@fashionstyle.org',
        avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&auto=format&fit=crop&q=80',
        plan: 'Enterprise',
        status: 'Active',
        mrr: 299,
        billingCycle: 'Annual',
        joinedDate: 'May 04, 2025',
        nextRenewal: 'May 04, 2027',
    },
    {
        id: 'SUB-9027',
        name: 'Daniel Kim',
        email: 'dkim@fintechcore.io',
        avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&auto=format&fit=crop&q=80',
        plan: 'Team',
        status: 'Canceled',
        mrr: 0,
        billingCycle: 'Monthly',
        joinedDate: 'Dec 12, 2024',
        nextRenewal: 'N/A',
    },
];

export function SubscribersDataGrid({ subscribers = defaultSubscribers }: { subscribers?: SubscriberItem[] }) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState<'All' | 'Active' | 'Pending' | 'Past Due' | 'Canceled'>('All');

    const filteredSubscribers = subscribers.filter((sub) => {
        const matchesSearch =
            sub.name.toLowerCase().includes(search.toLowerCase()) ||
            sub.email.toLowerCase().includes(search.toLowerCase()) ||
            sub.plan.toLowerCase().includes(search.toLowerCase());

        const matchesStatus = statusFilter === 'All' || sub.status === statusFilter;
        return matchesSearch && matchesStatus;
    });

    const getPlanBadge = (plan: SubscriberItem['plan']) => {
        switch (plan) {
            case 'Enterprise':
                return <Badge className="bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800">Enterprise</Badge>;
            case 'Team':
                return <Badge className="bg-blue-500/15 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800">Team</Badge>;
            case 'Pro':
                return <Badge className="bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800">Pro</Badge>;
            default:
                return <Badge variant="outline">Starter</Badge>;
        }
    };

    const getStatusBadge = (status: SubscriberItem['status']) => {
        switch (status) {
            case 'Active':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        <CheckCircle2 className="size-3.5" /> Active
                    </span>
                );
            case 'Pending':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 dark:text-amber-400">
                        <Clock className="size-3.5" /> Pending
                    </span>
                );
            case 'Past Due':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 dark:text-rose-400">
                        <ShieldAlert className="size-3.5" /> Past Due
                    </span>
                );
            default:
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-muted-foreground">
                        <XCircle className="size-3.5" /> Canceled
                    </span>
                );
        }
    };

    return (
        <Card className="border border-sidebar-border/70 bg-card">
            <CardHeader className="flex flex-col gap-3 pb-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <CardTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                        <CreditCard className="size-4 text-indigo-500" />
                        Subscribers Directory
                    </CardTitle>
                    <p className="text-xs text-muted-foreground">
                        Manage all recurring subscription accounts and billing status
                    </p>
                </div>

                {/* Filter & Search Bar */}
                <div className="flex flex-wrap items-center gap-2">
                    <div className="relative w-full sm:w-56">
                        <Search className="absolute left-2.5 top-2.5 size-4 text-muted-foreground" />
                        <Input
                            placeholder="Search subscribers..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="h-9 pl-8 text-xs"
                        />
                    </div>

                    <div className="flex items-center gap-1 rounded-md bg-neutral-100 p-1 dark:bg-neutral-800 text-xs">
                        {(['All', 'Active', 'Pending', 'Past Due'] as const).map((tab) => (
                            <button
                                key={tab}
                                type="button"
                                onClick={() => setStatusFilter(tab)}
                                className={`rounded-sm px-2 py-0.5 font-medium transition-all ${
                                    statusFilter === tab
                                        ? 'bg-white text-foreground shadow-xs dark:bg-neutral-700 dark:text-white'
                                        : 'text-muted-foreground hover:text-foreground'
                                }`}
                            >
                                {tab}
                            </button>
                        ))}
                    </div>
                </div>
            </CardHeader>

            <CardContent className="p-0">
                <div className="overflow-x-auto">
                    <table className="w-full text-left text-xs">
                        <thead className="border-y border-sidebar-border/60 bg-neutral-50/50 dark:bg-neutral-900/50 text-muted-foreground uppercase font-semibold">
                            <tr>
                                <th className="px-4 py-3">Subscriber</th>
                                <th className="px-4 py-3">Plan Tier</th>
                                <th className="px-4 py-3">Status</th>
                                <th className="px-4 py-3">Billing</th>
                                <th className="px-4 py-3">MRR</th>
                                <th className="px-4 py-3">Renewal Date</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-sidebar-border/40">
                            {filteredSubscribers.length === 0 ? (
                                <tr>
                                    <td colSpan={7} className="py-8 text-center text-muted-foreground">
                                        No subscribers found matching criteria.
                                    </td>
                                </tr>
                            ) : (
                                filteredSubscribers.map((sub) => (
                                    <tr
                                        key={sub.id}
                                        className="transition-colors hover:bg-neutral-50/80 dark:hover:bg-neutral-800/40"
                                    >
                                        <td className="px-4 py-3">
                                            <div className="flex items-center gap-3">
                                                <Avatar className="size-8 border border-neutral-200 dark:border-neutral-700">
                                                    <AvatarImage src={sub.avatar} />
                                                    <AvatarFallback>{sub.name.substring(0, 2).toUpperCase()}</AvatarFallback>
                                                </Avatar>
                                                <div>
                                                    <div className="font-semibold text-foreground">{sub.name}</div>
                                                    <div className="text-[11px] text-muted-foreground">{sub.email}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-4 py-3">{getPlanBadge(sub.plan)}</td>
                                        <td className="px-4 py-3">{getStatusBadge(sub.status)}</td>
                                        <td className="px-4 py-3 text-muted-foreground font-medium">{sub.billingCycle}</td>
                                        <td className="px-4 py-3 font-semibold text-foreground">${sub.mrr}/mo</td>
                                        <td className="px-4 py-3 text-muted-foreground">{sub.nextRenewal}</td>
                                        <td className="px-4 py-3 text-right">
                                            <div className="flex items-center justify-end gap-1">
                                                <Button size="icon" variant="ghost" className="size-7 text-muted-foreground hover:text-foreground">
                                                    <Download className="size-3.5" />
                                                </Button>
                                                <Button size="icon" variant="ghost" className="size-7 text-muted-foreground hover:text-foreground">
                                                    <MoreHorizontal className="size-3.5" />
                                                </Button>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between border-t border-sidebar-border/60 px-4 py-3 text-xs text-muted-foreground">
                    <div>
                        Showing <strong>{filteredSubscribers.length}</strong> of <strong>{subscribers.length}</strong> subscribers
                    </div>
                    <div className="flex items-center gap-2">
                        <Button variant="outline" size="sm" className="h-7 text-xs" disabled>
                            Previous
                        </Button>
                        <Button variant="outline" size="sm" className="h-7 text-xs">
                            Next
                        </Button>
                    </div>
                </div>
            </CardContent>
        </Card>
    );
}
