import React, { useState } from 'react';
import {
    BadgeCheck,
    CheckCircle2,
    Clock,
    MoreHorizontal,
    Search,
    Shield,
    ShieldAlert,
    UserCheck,
    Users,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';

export interface UserItem {
    id: string;
    name: string;
    email: string;
    handle: string;
    avatar?: string;
    role: 'Super Admin' | 'Admin' | 'Editor' | 'User';
    status: 'Verified' | 'Pending' | 'Suspended';
    joinedDate: string;
    lastActive: string;
}

const defaultUsers: UserItem[] = [
    {
        id: 'USR-101',
        name: 'Sarah Connor',
        email: 'sarah.connor@learnersmall.com',
        handle: '@sarahc',
        avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150&auto=format&fit=crop&q=80',
        role: 'Super Admin',
        status: 'Verified',
        joinedDate: 'Jan 10, 2024',
        lastActive: '2 mins ago',
    },
    {
        id: 'USR-102',
        name: 'James Wright',
        email: 'james.wright@learnersmall.com',
        handle: '@jwright',
        avatar: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=150&auto=format&fit=crop&q=80',
        role: 'Admin',
        status: 'Verified',
        joinedDate: 'Mar 14, 2024',
        lastActive: '18 mins ago',
    },
    {
        id: 'USR-103',
        name: 'Elena Rostova',
        email: 'elena.rostova@designstudio.org',
        handle: '@erostova',
        avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
        role: 'Editor',
        status: 'Verified',
        joinedDate: 'Aug 22, 2024',
        lastActive: '1 hour ago',
    },
    {
        id: 'USR-104',
        name: 'Michael Scott',
        email: 'm.scott@dundermifflin.com',
        handle: '@mscott',
        avatar: 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?w=150&auto=format&fit=crop&q=80',
        role: 'User',
        status: 'Pending',
        joinedDate: 'Aug 09, 2026',
        lastActive: '3 hours ago',
    },
    {
        id: 'USR-105',
        name: 'Lisa Simpson',
        email: 'lisa.simpson@springfield.edu',
        handle: '@lisa_s',
        avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=150&auto=format&fit=crop&q=80',
        role: 'User',
        status: 'Verified',
        joinedDate: 'Feb 19, 2025',
        lastActive: 'Yesterday',
    },
    {
        id: 'USR-106',
        name: 'Kevin Smith',
        email: 'kevin.smith@spamdomain.xyz',
        handle: '@ksmith_fake',
        avatar: 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=150&auto=format&fit=crop&q=80',
        role: 'User',
        status: 'Suspended',
        joinedDate: 'Jul 01, 2026',
        lastActive: '5 days ago',
    },
];

export function UsersDataGrid({ users = defaultUsers }: { users?: UserItem[] }) {
    const [search, setSearch] = useState('');
    const [roleFilter, setRoleFilter] = useState<'All' | 'Super Admin' | 'Admin' | 'Editor' | 'User'>('All');

    const filteredUsers = users.filter((u) => {
        const matchesSearch =
            u.name.toLowerCase().includes(search.toLowerCase()) ||
            u.email.toLowerCase().includes(search.toLowerCase()) ||
            u.handle.toLowerCase().includes(search.toLowerCase());

        const matchesRole = roleFilter === 'All' || u.role === roleFilter;
        return matchesSearch && matchesRole;
    });

    const getRoleBadge = (role: UserItem['role']) => {
        switch (role) {
            case 'Super Admin':
                return <Badge className="bg-purple-500/15 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-800">Super Admin</Badge>;
            case 'Admin':
                return <Badge className="bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800">Admin</Badge>;
            case 'Editor':
                return <Badge className="bg-blue-500/15 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800">Editor</Badge>;
            default:
                return <Badge variant="outline">User</Badge>;
        }
    };

    const getStatusBadge = (status: UserItem['status']) => {
        switch (status) {
            case 'Verified':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        <BadgeCheck className="size-3.5 text-emerald-500" /> Verified
                    </span>
                );
            case 'Pending':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-amber-600 dark:text-amber-400">
                        <Clock className="size-3.5" /> Pending
                    </span>
                );
            case 'Suspended':
                return (
                    <span className="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 dark:text-rose-400">
                        <ShieldAlert className="size-3.5" /> Suspended
                    </span>
                );
        }
    };

    return (
        <Card className="border border-sidebar-border/70 bg-card">
            <CardHeader className="flex flex-col gap-3 pb-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <CardTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                        <Users className="size-4 text-indigo-500" />
                        Users Management
                    </CardTitle>
                    <p className="text-xs text-muted-foreground">
                        System accounts, access permissions, and activity monitoring
                    </p>
                </div>

                <div className="flex flex-wrap items-center gap-2">
                    <div className="relative w-full sm:w-52">
                        <Search className="absolute left-2.5 top-2.5 size-4 text-muted-foreground" />
                        <Input
                            placeholder="Search users..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="h-9 pl-8 text-xs"
                        />
                    </div>

                    <div className="flex items-center gap-1 rounded-md bg-neutral-100 p-1 dark:bg-neutral-800 text-xs">
                        {(['All', 'Admin', 'Editor', 'User'] as const).map((role) => (
                            <button
                                key={role}
                                type="button"
                                onClick={() => setRoleFilter(role as any)}
                                className={`rounded-sm px-2 py-0.5 font-medium transition-all ${
                                    roleFilter === role
                                        ? 'bg-white text-foreground shadow-xs dark:bg-neutral-700 dark:text-white'
                                        : 'text-muted-foreground hover:text-foreground'
                                }`}
                            >
                                {role}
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
                                <th className="px-4 py-3">User</th>
                                <th className="px-4 py-3">Role</th>
                                <th className="px-4 py-3">Status</th>
                                <th className="px-4 py-3">Joined Date</th>
                                <th className="px-4 py-3">Last Active</th>
                                <th className="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-sidebar-border/40">
                            {filteredUsers.length === 0 ? (
                                <tr>
                                    <td colSpan={6} className="py-8 text-center text-muted-foreground">
                                        No users found matching query.
                                    </td>
                                </tr>
                            ) : (
                                filteredUsers.map((u) => (
                                    <tr
                                        key={u.id}
                                        className="transition-colors hover:bg-neutral-50/80 dark:hover:bg-neutral-800/40"
                                    >
                                        <td className="px-4 py-3">
                                            <div className="flex items-center gap-3">
                                                <Avatar className="size-8 border border-neutral-200 dark:border-neutral-700">
                                                    <AvatarImage src={u.avatar} />
                                                    <AvatarFallback>{u.name.substring(0, 2).toUpperCase()}</AvatarFallback>
                                                </Avatar>
                                                <div>
                                                    <div className="font-semibold text-foreground flex items-center gap-1">
                                                        {u.name}
                                                        <span className="text-[10px] text-muted-foreground font-normal">{u.handle}</span>
                                                    </div>
                                                    <div className="text-[11px] text-muted-foreground">{u.email}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-4 py-3">{getRoleBadge(u.role)}</td>
                                        <td className="px-4 py-3">{getStatusBadge(u.status)}</td>
                                        <td className="px-4 py-3 text-muted-foreground">{u.joinedDate}</td>
                                        <td className="px-4 py-3 font-medium text-foreground">{u.lastActive}</td>
                                        <td className="px-4 py-3 text-right">
                                            <Button size="icon" variant="ghost" className="size-7 text-muted-foreground hover:text-foreground">
                                                <MoreHorizontal className="size-3.5" />
                                            </Button>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                <div className="flex items-center justify-between border-t border-sidebar-border/60 px-4 py-3 text-xs text-muted-foreground">
                    <div>
                        Showing <strong>{filteredUsers.length}</strong> of <strong>{users.length}</strong> system users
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
