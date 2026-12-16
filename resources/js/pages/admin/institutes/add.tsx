import React, { useState } from 'react';
import { Head, router, useForm } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { toast } from 'sonner';
import {
    AlertTriangle,
    ArrowLeft,
    Building2,
    Check,
    CheckCircle2,
    Eye,
    EyeOff,
    Globe,
    Image as ImageIcon,
    Info,
    Lock,
    Mail,
    Phone,
    ShieldCheck,
    Sparkles,
    User,
} from 'lucide-react';

export default function AddInstitute() {
    const [showPassword, setShowPassword] = useState(false);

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

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/administrator/institute/create', {
            preserveScroll: true,
            onSuccess: (page) => {
                const flashMessage = (page.props as any)?.flash?.success || 'Institute created successfully.';
                toast.success('Institute Created!', {
                    description: flashMessage,
                });
            },
            onError: (errors) => {
                const errorCount = Object.keys(errors).length;
                toast.error('Creation Failed', {
                    description: `Please fix the ${errorCount} error${errorCount > 1 ? 's' : ''} in the form before submitting.`,
                });
            },
        });
    };

    // Helper for generating suggested subdomain from institute name
    const handleNameChange = (val: string) => {
        form.setData((prevData) => {
            const updated = { ...prevData, name: val };
            // Auto-suggest subdomain if user hasn't manually edited it significantly
            if (!prevData.subdomain || prevData.subdomain === prevData.name.toLowerCase().replace(/[^a-z0-9]/g, '')) {
                updated.subdomain = val.toLowerCase().replace(/[^a-z0-9]/g, '');
            }
            return updated;
        });
    };

    return (
        <AppLayout
            breadcrumbs={[
                { title: 'Admin Portal', href: '/superadmin/dashboard' },
                { title: 'Institutes', href: '/administrator/institutes' },
                { title: 'Add Institute', href: '/administrator/institute/add' },
            ]}
        >
            <Head title="Add Institute | LearnersMall Admin" />

            <div className="flex flex-col gap-6 p-4 md:p-6 max-w-7xl mx-auto w-full">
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
                                <h1 className="text-2xl font-bold tracking-tight text-foreground">
                                    Add New Institute
                                </h1>
                                <Badge variant="outline" className="bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20">
                                    Tenant Onboarding
                                </Badge>
                            </div>
                            <p className="mt-1 text-xs text-muted-foreground">
                                Register a new tenant organization, configure custom subdomain, and create the administrator profile.
                            </p>
                        </div>
                    </div>
                </div>

                <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    {/* Main Form Section - 8 Cols */}
                    <div className="lg:col-span-8 space-y-6">
                        {/* Section 1: Institute Information */}
                        <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                            <CardHeader className="pb-4">
                                <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                    <Building2 className="size-5" />
                                    <CardTitle className="text-base font-bold">1. Institute Details</CardTitle>
                                </div>
                                <CardDescription className="text-xs">
                                    Core profile data and tenant identification details.
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="space-y-1.5">
                                    <Label htmlFor="name" className="text-xs font-semibold">
                                        Institute Name <span className="text-rose-500">*</span>
                                    </Label>
                                    <Input
                                        id="name"
                                        placeholder="e.g. Apex Academy of Learning"
                                        value={form.data.name}
                                        onChange={(e) => handleNameChange(e.target.value)}
                                        className="h-10 text-xs"
                                        required
                                    />
                                    {form.errors.name && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.name}</p>
                                    )}
                                </div>

                                <div className="space-y-1.5">
                                    <Label htmlFor="subdomain" className="text-xs font-semibold">
                                        Tenant Subdomain Slug
                                    </Label>
                                    <div className="flex items-center gap-2">
                                        <div className="relative flex-1">
                                            <Globe className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                            <Input
                                                id="subdomain"
                                                placeholder="e.g. apexacademy"
                                                value={form.data.subdomain}
                                                onChange={(e) => form.setData('subdomain', e.target.value.toLowerCase().replace(/[^a-z0-9-]/g, ''))}
                                                className="pl-9 h-10 text-xs font-mono"
                                            />
                                        </div>
                                        <span className="text-xs font-mono text-muted-foreground bg-muted px-3 py-2.5 rounded-md border border-sidebar-border">
                                            .learnersmall.com
                                        </span>
                                    </div>
                                    <p className="text-[11px] text-muted-foreground">
                                        Only lowercase letters, numbers, and hyphens allowed.
                                    </p>
                                    {form.errors.subdomain && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.subdomain}</p>
                                    )}
                                </div>

                                <div className="space-y-1.5">
                                    <Label htmlFor="logo" className="text-xs font-semibold">
                                        Institute Logo URL
                                    </Label>
                                    <div className="relative">
                                        <ImageIcon className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                        <Input
                                            id="logo"
                                            placeholder="https://example.com/logo.png"
                                            value={form.data.logo}
                                            onChange={(e) => form.setData('logo', e.target.value)}
                                            className="pl-9 h-10 text-xs"
                                        />
                                    </div>
                                    {form.errors.logo && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.logo}</p>
                                    )}
                                </div>

                                <div className="pt-2 flex items-center space-x-3 bg-muted/30 p-3 rounded-lg border border-sidebar-border/50">
                                    <Checkbox
                                        id="is_active"
                                        checked={form.data.is_active}
                                        onCheckedChange={(checked) => form.setData('is_active', Boolean(checked))}
                                    />
                                    <div className="grid gap-0.5 leading-none">
                                        <Label htmlFor="is_active" className="text-xs font-medium cursor-pointer">
                                            Activate Institute Tenant
                                        </Label>
                                        <p className="text-[11px] text-muted-foreground">
                                            When enabled, this institute can log in and access the LMS portal immediately.
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Section 2: Contact Information */}
                        <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                            <CardHeader className="pb-4">
                                <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                    <Mail className="size-5" />
                                    <CardTitle className="text-base font-bold">2. Contact Information</CardTitle>
                                </div>
                                <CardDescription className="text-xs">
                                    Official communication channels for this organization.
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="space-y-1.5">
                                    <Label htmlFor="email" className="text-xs font-semibold">
                                        Official Email Address
                                    </Label>
                                    <div className="relative">
                                        <Mail className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                        <Input
                                            id="email"
                                            type="email"
                                            placeholder="contact@institute.com"
                                            value={form.data.email}
                                            onChange={(e) => form.setData('email', e.target.value)}
                                            className="pl-9 h-10 text-xs"
                                        />
                                    </div>
                                    {form.errors.email && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.email}</p>
                                    )}
                                </div>

                                <div className="space-y-1.5">
                                    <Label htmlFor="phone" className="text-xs font-semibold">
                                        Phone Number
                                    </Label>
                                    <div className="relative">
                                        <Phone className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                        <Input
                                            id="phone"
                                            placeholder="+91 9876543210"
                                            value={form.data.phone}
                                            onChange={(e) => form.setData('phone', e.target.value)}
                                            className="pl-9 h-10 text-xs"
                                        />
                                    </div>
                                    {form.errors.phone && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.phone}</p>
                                    )}
                                </div>
                            </CardContent>
                        </Card>

                        {/* Section 3: Admin Credentials */}
                        <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                            <CardHeader className="pb-4">
                                <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                    <ShieldCheck className="size-5" />
                                    <CardTitle className="text-base font-bold">3. Primary Administrator Account</CardTitle>
                                </div>
                                <CardDescription className="text-xs">
                                    Create initial super administrator credentials for managing this institute.
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="space-y-1.5">
                                    <Label htmlFor="admin_name" className="text-xs font-semibold">
                                        Admin Full Name <span className="text-rose-500">*</span>
                                    </Label>
                                    <div className="relative">
                                        <User className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                        <Input
                                            id="admin_name"
                                            placeholder="e.g. Rahul Sharma"
                                            value={form.data.admin_name}
                                            onChange={(e) => form.setData('admin_name', e.target.value)}
                                            className="pl-9 h-10 text-xs"
                                            required
                                        />
                                    </div>
                                    {form.errors.admin_name && (
                                        <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.admin_name}</p>
                                    )}
                                </div>

                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div className="space-y-1.5">
                                        <Label htmlFor="admin_mobile" className="text-xs font-semibold">
                                            Admin Mobile Number <span className="text-rose-500">*</span>
                                        </Label>
                                        <div className="relative">
                                            <Phone className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                            <Input
                                                id="admin_mobile"
                                                placeholder="9876543210"
                                                value={form.data.admin_mobile}
                                                onChange={(e) => form.setData('admin_mobile', e.target.value)}
                                                className="pl-9 h-10 text-xs"
                                                required
                                            />
                                        </div>
                                        <p className="text-[11px] text-muted-foreground">Used for OTP & primary log in.</p>
                                        {form.errors.admin_mobile && (
                                            <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.admin_mobile}</p>
                                        )}
                                    </div>

                                    <div className="space-y-1.5">
                                        <Label htmlFor="admin_password" className="text-xs font-semibold">
                                            Account Password <span className="text-rose-500">*</span>
                                        </Label>
                                        <div className="relative">
                                            <Lock className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                            <Input
                                                id="admin_password"
                                                type={showPassword ? 'text' : 'password'}
                                                placeholder="Minimum 8 characters"
                                                value={form.data.admin_password}
                                                onChange={(e) => form.setData('admin_password', e.target.value)}
                                                className="pl-9 pr-10 h-10 text-xs"
                                                required
                                            />
                                            <button
                                                type="button"
                                                onClick={() => setShowPassword(!showPassword)}
                                                className="absolute right-3 top-3 text-muted-foreground hover:text-foreground transition-colors"
                                            >
                                                {showPassword ? <EyeOff className="size-4" /> : <Eye className="size-4" />}
                                            </button>
                                        </div>
                                        {form.errors.admin_password && (
                                            <p className="text-[11px] font-medium text-rose-500 mt-1">{form.errors.admin_password}</p>
                                        )}
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Form Submission Actions */}
                        <div className="flex items-center justify-end gap-3 pt-2">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => router.get('/administrator/institutes')}
                                className="h-10 px-5 text-xs"
                            >
                                Cancel
                            </Button>
                            <Button
                                type="submit"
                                disabled={form.processing}
                                className="h-10 px-6 text-xs bg-indigo-600 hover:bg-indigo-700 text-white gap-2 shadow-sm font-semibold"
                            >
                                {form.processing ? (
                                    <>
                                        <span className="size-4 border-2 border-white/20 border-t-white rounded-full animate-spin" />
                                        Creating Institute...
                                    </>
                                ) : (
                                    <>
                                        <Building2 className="size-4" />
                                        Create Institute Tenant
                                    </>
                                )}
                            </Button>
                        </div>
                    </div>

                    {/* Right Column: Live Tenant Preview & Info Card - 4 Cols */}
                    <div className="lg:col-span-4 space-y-6">
                        {/* Live Card Preview */}
                        <Card className="border border-indigo-500/20 bg-gradient-to-b from-indigo-500/5 via-card to-card shadow-sm sticky top-6">
                            <CardHeader className="pb-3 border-b border-sidebar-border/50">
                                <div className="flex items-center justify-between">
                                    <Badge variant="outline" className="bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/30 text-[10px] uppercase font-bold tracking-wider">
                                        Live Tenant Preview
                                    </Badge>
                                    {form.data.is_active ? (
                                        <span className="inline-flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">
                                            <span className="size-1.5 rounded-full bg-emerald-500" />
                                            Active Status
                                        </span>
                                    ) : (
                                        <span className="inline-flex items-center gap-1 text-[10px] text-rose-600 dark:text-rose-400 font-semibold bg-rose-500/10 px-2 py-0.5 rounded-full border border-rose-500/20">
                                            <span className="size-1.5 rounded-full bg-rose-500" />
                                            Inactive
                                        </span>
                                    )}
                                </div>
                            </CardHeader>
                            <CardContent className="pt-4 space-y-4">
                                <div className="flex items-center gap-3">
                                    {form.data.logo ? (
                                        <img
                                            src={form.data.logo}
                                            alt="Logo preview"
                                            className="size-12 rounded-xl object-contain border border-sidebar-border bg-background p-1"
                                            onError={(e) => {
                                                (e.target as HTMLElement).style.display = 'none';
                                            }}
                                        />
                                    ) : (
                                        <div className="flex size-12 items-center justify-center rounded-xl bg-indigo-600 text-white text-xl font-bold shadow-xs">
                                            {form.data.name ? form.data.name.charAt(0).toUpperCase() : 'I'}
                                        </div>
                                    )}
                                    <div className="overflow-hidden">
                                        <h3 className="text-base font-bold text-foreground truncate">
                                            {form.data.name || 'Institute Name'}
                                        </h3>
                                        <p className="text-xs text-muted-foreground truncate">
                                            {form.data.email || 'No email specified'}
                                        </p>
                                    </div>
                                </div>

                                <Separator className="my-2 bg-sidebar-border/50" />

                                <div className="space-y-2 text-xs">
                                    <div className="flex items-center justify-between text-muted-foreground">
                                        <span>Subdomain Domain:</span>
                                    </div>
                                    <div className="p-2.5 rounded-lg bg-background border border-sidebar-border font-mono text-[11px] text-indigo-600 dark:text-indigo-400 font-semibold flex items-center gap-1.5 break-all">
                                        <Globe className="size-3.5 shrink-0" />
                                        https://{form.data.subdomain || 'subdomain'}.learnersmall.com
                                    </div>
                                </div>

                                <div className="space-y-2 text-xs pt-1">
                                    <div className="text-muted-foreground font-medium">Administrator Profile:</div>
                                    <div className="p-2.5 rounded-lg bg-muted/40 border border-sidebar-border/60 space-y-1">
                                        <div className="flex items-center justify-between">
                                            <span className="font-semibold text-foreground">{form.data.admin_name || 'Admin Name'}</span>
                                            <Badge variant="outline" className="text-[10px] h-4">Institute Admin</Badge>
                                        </div>
                                        <p className="text-muted-foreground text-[11px]">
                                            Mobile: {form.data.admin_mobile || 'Not set'}
                                        </p>
                                    </div>
                                </div>

                                <div className="rounded-lg bg-indigo-500/5 p-3 border border-indigo-500/10 text-[11px] text-muted-foreground flex items-start gap-2 mt-2">
                                    <Info className="size-4 text-indigo-500 shrink-0 mt-0.5" />
                                    <span>
                                        Upon submission, the tenant database scope and Spatie permissions will automatically be initialized.
                                    </span>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
