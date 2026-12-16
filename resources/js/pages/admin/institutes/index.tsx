import React, { useState } from 'react';
import { Head, router, useForm } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Checkbox } from '@/components/ui/checkbox';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuLabel, DropdownMenuSeparator, DropdownMenuTrigger, } from '@/components/ui/dropdown-menu';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Building2, CheckCircle2, Edit3, Globe, Mail, MoreHorizontal, Phone, Plus, Search, Trash2, XCircle } from 'lucide-react';
import { toast } from 'sonner';

interface Institute {
    id: number;
    uuid: string;
    name: string;
    subdomain: string | null;
    email: string | null;
    phone: string | null;
    logo: string | null;
    is_active: boolean;
    created_at: string;
    updated_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface InstitutesPaginated {
    data: Institute[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: PaginationLink[];
}

interface Props {
    institutes: InstitutesPaginated;
    filters: {
        search: string;
        status: string;
    };
    stats: {
        total: number;
        active: number;
        inactive: number;
    };
    flash?: {
        success?: string;
        error?: string;
    };
}

export default function InstitutesIndex({ institutes, filters, stats, flash }: Props) {
    const [searchQuery, setSearchQuery] = useState(filters.search || '');
    const [statusFilter, setStatusFilter] = useState(filters.status || 'all');

    // Modal states
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [editingInstitute, setEditingInstitute] = useState<Institute | null>(null);
    const [deletingInstitute, setDeletingInstitute] = useState<Institute | null>(null);

    // Inertia form for Create & Edit
    const form = useForm({
        name: '',
        subdomain: '',
        email: '',
        phone: '',
        logo: '',
        is_active: true,
        admin_name: '',
        admin_mobile: '',
        admin_password: '',
    });

    const handleSearchSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(
            '/administrator/institutes',
            { search: searchQuery, status: statusFilter },
            { preserveState: true, replace: true }
        );
    };

    const handleStatusFilterChange = (value: string) => {
        setStatusFilter(value);
        router.get(
            '/administrator/institutes',
            { search: searchQuery, status: value },
            { preserveState: true, replace: true }
        );
    };

    const handleDeleteSubmit = (e?: React.FormEvent) => {
        if (e) e.preventDefault();
        if (!deletingInstitute) return;
        const instituteName = deletingInstitute.name;
        router.post(
            `/administrator/institute/delete`,
            { uuid: deletingInstitute.uuid },
            {
                onSuccess: (page) => {
                    setDeletingInstitute(null);
                    const flashMsg = (page.props as any)?.flash?.message || (page.props as any)?.flash?.success || `Institute "${instituteName}" deleted successfully.`;
                    toast.success('Institute Deleted', {
                        description: flashMsg,
                    });
                },
                onError: (errors) => {
                    toast.error('Delete Failed', {
                        description: errors.error || 'Failed to delete institute.',
                    });
                },
            }
        );
    };

    return (
        <AppLayout
            breadcrumbs={[
                { title: 'Admin Portal', href: '/administrator/dashboard' },
                { title: 'Institutes', href: '/administrator/institutes' },
            ]}
        >
            <Head title="Institutes Directory | LearnersMall" />
            <div className="flex flex-col gap-6 p-4 md:p-6">
                {/* Header Action Bar */}
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-sidebar-border/50 pb-4">
                    <div>
                        <div className="flex items-center gap-2">
                            <h1 className="text-2xl font-bold tracking-tight text-foreground">
                                Institutes Directory
                            </h1>
                            <Badge variant="outline" className="bg-indigo-500/10 text-indigo-600 border-indigo-500/20">
                                Multi-Tenant Support
                            </Badge>
                        </div>
                        <p className="mt-1 text-xs text-muted-foreground">
                            Create, configure, and manage active tenant institutes on the platform.
                        </p>
                    </div>
                    <div className="flex items-center gap-2 sm:shrink-0">
                        <Button
                            onClick={() => router.get('/administrator/institute/add')}
                            className="h-9 gap-1.5 text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs"
                        >
                            <Plus className="size-4" />
                            Add Institute
                        </Button>
                        <Button
                            variant="outline"
                            onClick={() => router.get('/administrator/institutes/trash')}
                            className="h-9 gap-1.5 text-xs shadow-xs"
                        >
                            <Trash2 className="size-4 text-rose-500" />
                            Trash
                        </Button>
                    </div>
                </div>

                {/* Stat Cards Overview */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <Card className="border border-sidebar-border/70 bg-card">
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                Total Institutes
                            </CardTitle>
                            <Building2 className="size-4 text-indigo-500" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-foreground">{stats.total}</div>
                            <p className="text-[11px] text-muted-foreground mt-1">Registered tenant accounts</p>
                        </CardContent>
                    </Card>

                    <Card className="border border-sidebar-border/70 bg-card">
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                Active Institutes
                            </CardTitle>
                            <CheckCircle2 className="size-4 text-emerald-500" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                                {stats.active}
                            </div>
                            <p className="text-[11px] text-muted-foreground mt-1">Currently operational</p>
                        </CardContent>
                    </Card>

                    <Card className="border border-sidebar-border/70 bg-card">
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                Inactive / Suspended
                            </CardTitle>
                            <XCircle className="size-4 text-rose-500" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-rose-600 dark:text-rose-400">
                                {stats.inactive}
                            </div>
                            <p className="text-[11px] text-muted-foreground mt-1">Pending setup or disabled</p>
                        </CardContent>
                    </Card>
                </div>

                {/* Filter and Search Bar */}
                <Card className="border border-sidebar-border/70 bg-card p-4">
                    <form onSubmit={handleSearchSubmit} className="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div className="relative flex-1">
                            <Search className="absolute left-3 top-2.5 size-4 text-muted-foreground" />
                            <Input
                                placeholder="Search by institute name, subdomain, or email..."
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                className="pl-9 h-9 text-xs"
                            />
                        </div>

                        <div className="w-full sm:w-48">
                            <Select value={statusFilter} onValueChange={handleStatusFilterChange}>
                                <SelectTrigger className="h-9 text-xs">
                                    <SelectValue placeholder="Status Filter" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all" className="text-xs">All Statuses</SelectItem>
                                    <SelectItem value="active" className="text-xs">Active Only</SelectItem>
                                    <SelectItem value="inactive" className="text-xs">Inactive Only</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <Button type="submit" variant="secondary" size="sm" className="h-9 text-xs">
                            Search
                        </Button>
                    </form>
                </Card>

                {/* Data Table */}
                <Card className="border border-sidebar-border/70 bg-card overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-sidebar-border/60 bg-muted/40 uppercase font-semibold text-muted-foreground">
                                <tr>
                                    <th className="px-4 py-3">Institute Name</th>
                                    <th className="px-4 py-3">Subdomain</th>
                                    <th className="px-4 py-3">Contact Details</th>
                                    <th className="px-4 py-3">Status</th>
                                    <th className="px-4 py-3">Created</th>
                                    <th className="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-sidebar-border/40">
                                {institutes.data.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="px-4 py-8 text-center text-muted-foreground">
                                            No institutes found matching your query.
                                        </td>
                                    </tr>
                                ) : (
                                    institutes.data.map((item) => (
                                        <tr key={item.id} className="hover:bg-muted/30 transition-colors">
                                            <td className="px-4 py-3 font-medium text-foreground">
                                                <div className="flex items-center gap-2">
                                                    <div className="flex size-8 items-center justify-center rounded-lg bg-indigo-500/10 text-indigo-600 font-bold">
                                                        {item.name.charAt(0).toUpperCase()}
                                                    </div>
                                                    <div>
                                                        <span className="font-semibold block">{item.name}</span>
                                                        <span className="text-[10px] text-muted-foreground font-mono">
                                                            UUID: {item.uuid ? item.uuid.substring(0, 8) + '...' : 'N/A'}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {item.subdomain ? (
                                                    <span className="inline-flex items-center gap-1 font-mono text-[11px] text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded border border-indigo-500/20">
                                                        <Globe className="size-3" />
                                                        {item.subdomain}.learnersmall.com
                                                    </span>
                                                ) : (
                                                    <span className="text-muted-foreground italic text-[11px]">Not configured</span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="space-y-0.5">
                                                    {item.email && (
                                                        <div className="flex items-center gap-1 text-muted-foreground text-[11px]">
                                                            <Mail className="size-3" />
                                                            {item.email}
                                                        </div>
                                                    )}
                                                    {item.phone && (
                                                        <div className="flex items-center gap-1 text-muted-foreground text-[11px]">
                                                            <Phone className="size-3" />
                                                            {item.phone}
                                                        </div>
                                                    )}
                                                    {!item.email && !item.phone && (
                                                        <span className="text-muted-foreground italic text-[11px]">No contact info</span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {item.is_active ? (
                                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-medium text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                                        <span className="size-1.5 rounded-full bg-emerald-500" />
                                                        Active
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-rose-500/10 px-2.5 py-0.5 text-[11px] font-medium text-rose-600 dark:text-rose-400 border border-rose-500/20">
                                                        <span className="size-1.5 rounded-full bg-rose-500" />
                                                        Inactive
                                                    </span>
                                                )}
                                            </td>
                                            <td className="px-4 py-3 text-muted-foreground text-[11px]">
                                                {new Date(item.created_at).toLocaleDateString(undefined, {
                                                    year: 'numeric',
                                                    month: 'short',
                                                    day: 'numeric',
                                                })}
                                            </td>
                                            <td className="px-4 py-3 text-right">
                                                <DropdownMenu>
                                                    <DropdownMenuTrigger asChild>
                                                        <Button variant="ghost" size="icon" className="size-7">
                                                            <MoreHorizontal className="size-4" />
                                                        </Button>
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="end" className="w-40 text-xs">
                                                        <DropdownMenuLabel>Actions</DropdownMenuLabel>
                                                        <DropdownMenuSeparator />
                                                        <DropdownMenuItem onClick={() => router.get(`/administrator/institute/${item.uuid}`)} className="cursor-pointer gap-2">
                                                            <Edit3 className="size-3.5 text-blue-500" />
                                                            Edit Institute
                                                        </DropdownMenuItem>
                                                        <DropdownMenuItem
                                                            onClick={() => setDeletingInstitute(item)}
                                                            className="cursor-pointer gap-2 text-rose-600 dark:text-rose-400 focus:text-rose-600"
                                                        >
                                                            <Trash2 className="size-3.5" />
                                                            Delete Institute
                                                        </DropdownMenuItem>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {/* Pagination Footer */}
                    {institutes.last_page > 1 && (
                        <div className="flex items-center justify-between border-t border-sidebar-border/60 px-4 py-3 text-xs">
                            <span className="text-muted-foreground">
                                Showing page {institutes.current_page} of {institutes.last_page} ({institutes.total} items)
                            </span>
                            <div className="flex items-center gap-1">
                                {institutes.links.map((link, idx) => (
                                    <Button
                                        key={idx}
                                        variant={link.active ? 'default' : 'outline'}
                                        size="sm"
                                        disabled={!link.url}
                                        onClick={() => link.url && router.get(link.url)}
                                        className="h-8 px-2.5 text-xs"
                                        dangerouslySetInnerHTML={{ __html: link.label }}
                                    />
                                ))}
                            </div>
                        </div>
                    )}
                </Card>
            </div>

            {/* Delete Confirmation Modal */}
            <Dialog open={Boolean(deletingInstitute)} onOpenChange={(open) => !open && setDeletingInstitute(null)}>
                <DialogContent className="sm:max-w-[425px]">
                    <form onSubmit={handleDeleteSubmit}>
                        <DialogHeader>
                            <DialogTitle className="text-rose-600 dark:text-rose-400 flex items-center gap-2">
                                <Trash2 className="size-5" />
                                Delete Institute
                            </DialogTitle>
                            <DialogDescription className="text-xs pt-2">
                                Are you sure you want to delete{' '}
                                <strong className="text-foreground">{deletingInstitute?.name}</strong>?
                                This action will soft-delete the institute from the database.
                            </DialogDescription>
                        </DialogHeader>

                        <input type="hidden" name="uuid" value={deletingInstitute?.uuid || ''} />

                        <DialogFooter className="pt-4">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setDeletingInstitute(null)}
                                className="h-9 text-xs"
                            >
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                variant="destructive"
                                className="h-9 text-xs"
                            >
                                Delete Institute
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </AppLayout>
    );
}
