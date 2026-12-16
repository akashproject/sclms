import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    ArrowLeft,
    Building2,
    Globe,
    Mail,
    Phone,
    RefreshCw,
    RotateCcw,
    Search,
    Trash2,
} from 'lucide-react';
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
    deleted_at: string | null;
}

interface Props {
    institutes: Institute[];
}

export default function TrashInstitutes({ institutes }: Props) {
    const [searchQuery, setSearchQuery] = useState('');
    const [restoringInstitute, setRestoringInstitute] = useState<Institute | null>(null);
    const [isRestoreAllOpen, setIsRestoreAllOpen] = useState(false);
    const [isProcessing, setIsProcessing] = useState(false);

    // Filter institutes by search query
    const filteredInstitutes = (institutes || []).filter((item) => {
        const query = searchQuery.toLowerCase().trim();
        if (!query) return true;
        return (
            item.name?.toLowerCase().includes(query) ||
            item.subdomain?.toLowerCase().includes(query) ||
            item.email?.toLowerCase().includes(query) ||
            item.phone?.toLowerCase().includes(query)
        );
    });

    const handleRestoreSubmit = (e?: React.FormEvent) => {
        if (e) e.preventDefault();
        if (!restoringInstitute) return;

        const name = restoringInstitute.name;
        setIsProcessing(true);

        router.post(
            '/administrator/institute/restore',
            { uuid: restoringInstitute.uuid },
            {
                onSuccess: (page) => {
                    setIsProcessing(false);
                    setRestoringInstitute(null);
                    const flashMsg =
                        (page.props as any)?.flash?.message ||
                        (page.props as any)?.flash?.success ||
                        `Institute "${name}" restored successfully.`;
                    toast.success('Institute Restored', {
                        description: flashMsg,
                    });
                },
                onError: (errors) => {
                    setIsProcessing(false);
                    toast.error('Restore Failed', {
                        description: errors.error || 'Failed to restore institute.',
                    });
                },
            }
        );
    };

    const handleRestoreAllSubmit = (e?: React.FormEvent) => {
        if (e) e.preventDefault();
        setIsProcessing(true);

        router.post(
            '/administrator/institute/restore-all',
            {},
            {
                onSuccess: (page) => {
                    setIsProcessing(false);
                    setIsRestoreAllOpen(false);
                    const flashMsg =
                        (page.props as any)?.flash?.message ||
                        (page.props as any)?.flash?.success ||
                        'All institutes restored successfully.';
                    toast.success('All Restored', {
                        description: flashMsg,
                    });
                },
                onError: (errors) => {
                    setIsProcessing(false);
                    toast.error('Restore All Failed', {
                        description: errors.error || 'Failed to restore all institutes.',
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
                { title: 'Trash', href: '/administrator/institutes/trash' },
            ]}
        >
            <Head title="Trashed Institutes | LearnersMall Admin" />

            <div className="flex flex-col gap-6 p-4 md:p-6">
                {/* Header Action Bar */}
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-sidebar-border/50 pb-4">
                    <div className="flex items-center gap-3">
                        <Button
                            variant="outline"
                            size="icon"
                            onClick={() => router.get('/administrator/institutes')}
                            className="size-9 rounded-lg"
                        >
                            <ArrowLeft className="size-4" />
                        </Button>
                        <div>
                            <div className="flex items-center gap-2">
                                <h1 className="text-2xl font-bold tracking-tight text-foreground flex items-center gap-2">
                                    <Trash2 className="size-6 text-rose-500" />
                                    Trashed Institutes
                                </h1>
                                <Badge
                                    variant="outline"
                                    className="bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20"
                                >
                                    {institutes?.length || 0} Archived
                                </Badge>
                            </div>
                            <p className="mt-1 text-xs text-muted-foreground">
                                Review and restore soft-deleted institute organizations.
                            </p>
                        </div>
                    </div>

                    {institutes && institutes.length > 0 && (
                        <div className="flex items-center gap-2 sm:shrink-0">
                            <Button
                                onClick={() => setIsRestoreAllOpen(true)}
                                className="h-9 gap-1.5 text-xs bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs"
                            >
                                <RotateCcw className="size-4" />
                                Restore All
                            </Button>
                        </div>
                    )}
                </div>

                {/* Filter and Search Bar */}
                <Card className="border border-sidebar-border/70 bg-card p-4">
                    <div className="relative flex-1">
                        <Search className="absolute left-3 top-2.5 size-4 text-muted-foreground" />
                        <Input
                            placeholder="Search trashed institutes by name, subdomain, or email..."
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            className="pl-9 h-9 text-xs"
                        />
                    </div>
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
                                    <th className="px-4 py-3">Deleted At</th>
                                    <th className="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-sidebar-border/40">
                                {filteredInstitutes.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="px-4 py-12 text-center text-muted-foreground">
                                            <div className="flex flex-col items-center justify-center gap-2">
                                                <Building2 className="size-10 text-muted-foreground/40" />
                                                <p className="font-semibold text-sm">No trashed institutes found</p>
                                                <p className="text-xs text-muted-foreground">
                                                    {searchQuery
                                                        ? 'No results match your search criteria.'
                                                        : 'All tenant institutes are active or cleanly managed.'}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                ) : (
                                    filteredInstitutes.map((item) => (
                                        <tr key={item.id} className="hover:bg-muted/30 transition-colors">
                                            <td className="px-4 py-3 font-medium text-foreground">
                                                <div className="flex items-center gap-2">
                                                    <div className="flex size-8 items-center justify-center rounded-lg bg-rose-500/10 text-rose-600 font-bold">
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
                                                    <span className="text-muted-foreground italic text-[11px]">
                                                        Not configured
                                                    </span>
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
                                                        <span className="text-muted-foreground italic text-[11px]">
                                                            No contact info
                                                        </span>
                                                    )}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3 text-muted-foreground text-[11px]">
                                                {item.deleted_at
                                                    ? new Date(item.deleted_at).toLocaleDateString(undefined, {
                                                        year: 'numeric',
                                                        month: 'short',
                                                        day: 'numeric',
                                                        hour: '2-digit',
                                                        minute: '2-digit',
                                                    })
                                                    : 'N/A'}
                                            </td>
                                            <td className="px-4 py-3 text-right">
                                                <Button
                                                    size="sm"
                                                    variant="outline"
                                                    onClick={() => setRestoringInstitute(item)}
                                                    className="h-8 gap-1.5 text-xs text-emerald-600 hover:text-emerald-700 hover:bg-emerald-500/10 border-emerald-500/30"
                                                >
                                                    <RotateCcw className="size-3.5" />
                                                    Restore
                                                </Button>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </Card>
            </div>

            {/* Single Restore Confirmation Modal */}
            <Dialog open={Boolean(restoringInstitute)} onOpenChange={(open) => !open && setRestoringInstitute(null)}>
                <DialogContent className="sm:max-w-[425px]">
                    <form onSubmit={handleRestoreSubmit}>
                        <DialogHeader>
                            <DialogTitle className="text-emerald-600 dark:text-emerald-400 flex items-center gap-2">
                                <RotateCcw className="size-5" />
                                Restore Institute
                            </DialogTitle>
                            <DialogDescription className="text-xs pt-2">
                                Are you sure you want to restore{' '}
                                <strong className="text-foreground">{restoringInstitute?.name}</strong>?
                                This will reinstate the institute and its access to the platform.
                            </DialogDescription>
                        </DialogHeader>

                        <input type="hidden" name="uuid" value={restoringInstitute?.uuid || ''} />

                        <DialogFooter className="pt-4">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setRestoringInstitute(null)}
                                className="h-9 text-xs"
                            >
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                disabled={isProcessing}
                                className="h-9 text-xs bg-emerald-600 hover:bg-emerald-700 text-white gap-1.5"
                            >
                                {isProcessing ? (
                                    <>
                                        <RefreshCw className="size-3.5 animate-spin" />
                                        Restoring...
                                    </>
                                ) : (
                                    <>
                                        <RotateCcw className="size-3.5" />
                                        Restore Institute
                                    </>
                                )}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>

            {/* Restore All Confirmation Modal */}
            <Dialog open={isRestoreAllOpen} onOpenChange={setIsRestoreAllOpen}>
                <DialogContent className="sm:max-w-[425px]">
                    <form onSubmit={handleRestoreAllSubmit}>
                        <DialogHeader>
                            <DialogTitle className="text-emerald-600 dark:text-emerald-400 flex items-center gap-2">
                                <RotateCcw className="size-5" />
                                Restore All Trashed Institutes
                            </DialogTitle>
                            <DialogDescription className="text-xs pt-2">
                                Are you sure you want to restore all{' '}
                                <strong className="text-foreground">{institutes?.length || 0}</strong> trashed institutes?
                            </DialogDescription>
                        </DialogHeader>

                        <DialogFooter className="pt-4">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setIsRestoreAllOpen(false)}
                                className="h-9 text-xs"
                            >
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                disabled={isProcessing}
                                className="h-9 text-xs bg-emerald-600 hover:bg-emerald-700 text-white gap-1.5"
                            >
                                {isProcessing ? (
                                    <>
                                        <RefreshCw className="size-3.5 animate-spin" />
                                        Restoring All...
                                    </>
                                ) : (
                                    <>
                                        <RotateCcw className="size-3.5" />
                                        Restore All
                                    </>
                                )}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </AppLayout>
    );
}
