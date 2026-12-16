import React, { useState } from 'react';
import { Head, useForm } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import { Separator } from '@/components/ui/separator';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { toast } from 'sonner';
import {
    Building2,
    Clock,
    Globe,
    Image as ImageIcon,
    Info,
    Mail,
    Phone,
    RefreshCw,
    Save,
    Share2,
    Shield,
    Sparkles,
} from 'lucide-react';

interface Timezone {
    id: number;
    name: string;
    value: string;
}

interface Props {
    settings?: Record<string, string>;
    timezones?: Timezone[];
}

export default function Settings({ settings = {}, timezones = [] }: Props) {
    const [activeTab, setActiveTab] = useState<'general' | 'branding' | 'seo' | 'social'>('general');

    const form = useForm({
        site_name: settings.site_name || 'LearnersMall',
        site_tagline: settings.site_tagline || 'Multi-Tenant Online Learning Platform',
        site_email: settings.site_email || 'admin@learnersmall.com',
        site_phone: settings.site_phone || '+91 98765 43210',
        site_address: settings.site_address || 'Kolkata, West Bengal, India',
        timezone: settings.timezone || 'Asia/Kolkata',
        currency_symbol: settings.currency_symbol || '₹',
        currency_code: settings.currency_code || 'INR',
        logo: settings.logo || '',
        logo_dark: settings.logo_dark || '',
        favicon: settings.favicon || '',
        copyright_text: settings.copyright_text || '© 2026 LearnersMall. All rights reserved.',
        meta_title: settings.meta_title || 'LearnersMall - LMS Platform',
        meta_keywords: settings.meta_keywords || 'LMS, Learning Platform, Online Courses, Education',
        meta_description: settings.meta_description || 'Powerful multi-tenant LMS platform for institutions and learners.',
        facebook_url: settings.facebook_url || '',
        twitter_url: settings.twitter_url || '',
        instagram_url: settings.instagram_url || '',
        linkedin_url: settings.linkedin_url || '',
        youtube_url: settings.youtube_url || '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        form.post('/administrator/save-settings', {
            preserveScroll: true,
            onSuccess: (page) => {
                const msg =
                    (page.props as any)?.flash?.success ||
                    (page.props as any)?.flash?.message ||
                    'Settings updated successfully.';
                toast.success('Settings Saved', {
                    description: msg,
                });
            },
            onError: (errors) => {
                toast.error('Save Failed', {
                    description: errors.error || 'Failed to update system settings.',
                });
            },
        });
    };

    return (
        <AppLayout
            breadcrumbs={[
                { title: 'Admin Portal', href: '/administrator' },
                { title: 'Settings', href: '/administrator/settings' },
            ]}
        >
            <Head title="System Settings | LearnersMall Admin" />

            <div className="flex flex-col gap-6 p-4 md:p-6 max-w-7xl mx-auto w-full">
                {/* Header Action Bar */}
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-sidebar-border/50 pb-4">
                    <div>
                        <div className="flex items-center gap-2">
                            <h1 className="text-2xl font-bold tracking-tight text-foreground flex items-center gap-2">
                                <Shield className="size-6 text-indigo-600 dark:text-indigo-400" />
                                System Settings
                            </h1>
                            <Badge
                                variant="outline"
                                className="bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20"
                            >
                                Platform Configuration
                            </Badge>
                        </div>
                        <p className="mt-1 text-xs text-muted-foreground">
                            Configure global website preferences, branding assets, timezones, and SEO metadata.
                        </p>
                    </div>

                    <div className="flex items-center gap-2 sm:shrink-0">
                        <Button
                            type="button"
                            onClick={handleSubmit}
                            disabled={form.processing}
                            className="h-9 gap-1.5 text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs font-semibold"
                        >
                            {form.processing ? (
                                <>
                                    <RefreshCw className="size-4 animate-spin" />
                                    Saving...
                                </>
                            ) : (
                                <>
                                    <Save className="size-4" />
                                    Save Settings
                                </>
                            )}
                        </Button>
                    </div>
                </div>

                <div className="flex border-b border-sidebar-border gap-2 text-xs">
                    <button
                        type="button"
                        onClick={() => setActiveTab('general')}
                        className={`flex items-center gap-2 px-4 py-2.5 font-semibold border-b-2 transition-colors ${activeTab === 'general'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400'
                            : 'border-transparent text-muted-foreground hover:text-foreground'
                            }`}
                    >
                        <Building2 className="size-4" />
                        General & Regional
                    </button>

                    <button
                        type="button"
                        onClick={() => setActiveTab('branding')}
                        className={`flex items-center gap-2 px-4 py-2.5 font-semibold border-b-2 transition-colors ${activeTab === 'branding'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400'
                            : 'border-transparent text-muted-foreground hover:text-foreground'
                            }`}
                    >
                        <ImageIcon className="size-4" />
                        Branding & Assets
                    </button>

                    <button
                        type="button"
                        onClick={() => setActiveTab('seo')}
                        className={`flex items-center gap-2 px-4 py-2.5 font-semibold border-b-2 transition-colors ${activeTab === 'seo'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400'
                            : 'border-transparent text-muted-foreground hover:text-foreground'
                            }`}
                    >
                        <Globe className="size-4" />
                        SEO & Metadata
                    </button>

                    <button
                        type="button"
                        onClick={() => setActiveTab('social')}
                        className={`flex items-center gap-2 px-4 py-2.5 font-semibold border-b-2 transition-colors ${activeTab === 'social'
                            ? 'border-indigo-600 text-indigo-600 dark:text-indigo-400'
                            : 'border-transparent text-muted-foreground hover:text-foreground'
                            }`}
                    >
                        <Share2 className="size-4" />
                        Social Media
                    </button>
                </div>

                <form onSubmit={handleSubmit} className="space-y-6">
                    {/* Tab 1: General & Regional */}
                    {activeTab === 'general' && (
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div className="lg:col-span-8 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                                    <CardHeader className="pb-4">
                                        <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                            <Building2 className="size-5" />
                                            <CardTitle className="text-base font-bold">General Information</CardTitle>
                                        </div>
                                        <CardDescription className="text-xs">
                                            Core platform name, contact details, and organization address.
                                        </CardDescription>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="space-y-1.5">
                                            <Label htmlFor="site_name" className="text-xs font-semibold">
                                                Site / Platform Name <span className="text-rose-500">*</span>
                                            </Label>
                                            <Input
                                                id="site_name"
                                                value={form.data.site_name}
                                                onChange={(e) => form.setData('site_name', e.target.value)}
                                                className="h-10 text-xs"
                                                required
                                            />
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="site_tagline" className="text-xs font-semibold">
                                                Site Tagline / Subtitle
                                            </Label>
                                            <Input
                                                id="site_tagline"
                                                value={form.data.site_tagline}
                                                onChange={(e) => form.setData('site_tagline', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div className="space-y-1.5">
                                                <Label htmlFor="site_email" className="text-xs font-semibold">
                                                    Official Support Email
                                                </Label>
                                                <div className="relative">
                                                    <Mail className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                                    <Input
                                                        id="site_email"
                                                        type="email"
                                                        value={form.data.site_email}
                                                        onChange={(e) => form.setData('site_email', e.target.value)}
                                                        className="pl-9 h-10 text-xs"
                                                    />
                                                </div>
                                            </div>

                                            <div className="space-y-1.5">
                                                <Label htmlFor="site_phone" className="text-xs font-semibold">
                                                    Contact Phone Number
                                                </Label>
                                                <div className="relative">
                                                    <Phone className="absolute left-3 top-3 size-4 text-muted-foreground" />
                                                    <Input
                                                        id="site_phone"
                                                        value={form.data.site_phone}
                                                        onChange={(e) => form.setData('site_phone', e.target.value)}
                                                        className="pl-9 h-10 text-xs"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="site_address" className="text-xs font-semibold">
                                                Physical Address
                                            </Label>
                                            <Input
                                                id="site_address"
                                                value={form.data.site_address}
                                                onChange={(e) => form.setData('site_address', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>
                                    </CardContent>
                                </Card>

                                <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                                    <CardHeader className="pb-4">
                                        <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                            <Clock className="size-5" />
                                            <CardTitle className="text-base font-bold">Timezone & Currency</CardTitle>
                                        </div>
                                        <CardDescription className="text-xs">
                                            System default timezone and monetary currency settings.
                                        </CardDescription>
                                    </CardHeader>
                                    <CardContent className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                        <div className="sm:col-span-2 space-y-1.5">
                                            <Label htmlFor="timezone" className="text-xs font-semibold">
                                                Default System Timezone
                                            </Label>
                                            <Select
                                                value={form.data.timezone}
                                                onValueChange={(val) => form.setData('timezone', val)}
                                            >
                                                <SelectTrigger className="h-10 text-xs">
                                                    <SelectValue placeholder="Select Timezone" />
                                                </SelectTrigger>
                                                <SelectContent className="max-h-60">
                                                    {timezones.length > 0 ? (
                                                        timezones.map((tz) => (
                                                            <SelectItem key={tz.id} value={tz.value} className="text-xs">
                                                                {tz.name}
                                                            </SelectItem>
                                                        ))
                                                    ) : (
                                                        <SelectItem value="Asia/Kolkata" className="text-xs">
                                                            (GMT+05:30) Kolkata
                                                        </SelectItem>
                                                    )}
                                                </SelectContent>
                                            </Select>
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="currency_symbol" className="text-xs font-semibold">
                                                Currency Symbol
                                            </Label>
                                            <Input
                                                id="currency_symbol"
                                                value={form.data.currency_symbol}
                                                onChange={(e) => form.setData('currency_symbol', e.target.value)}
                                                className="h-10 text-xs font-bold"
                                                placeholder="₹"
                                            />
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>

                            {/* Sidebar Info Card */}
                            <div className="lg:col-span-4 space-y-6">
                                <Card className="border border-indigo-500/20 bg-gradient-to-b from-indigo-500/5 via-card to-card shadow-xs">
                                    <CardHeader className="pb-3 border-b border-sidebar-border/50">
                                        <div className="flex items-center gap-2">
                                            <Sparkles className="size-4 text-indigo-500" />
                                            <h3 className="text-sm font-bold">General Settings Overview</h3>
                                        </div>
                                    </CardHeader>
                                    <CardContent className="pt-4 space-y-3 text-xs text-muted-foreground">
                                        <p>
                                            These properties control main branding variables, system time format, and email notification sender details across all tenant modules.
                                        </p>
                                        <div className="rounded-lg bg-indigo-500/5 p-3 border border-indigo-500/10 text-[11px] flex items-start gap-2">
                                            <Info className="size-4 text-indigo-500 shrink-0 mt-0.5" />
                                            <span>Changes are saved globally to the database settings table.</span>
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>
                        </div>
                    )}

                    {/* Tab 2: Branding & Assets */}
                    {activeTab === 'branding' && (
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div className="lg:col-span-8 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                                    <CardHeader className="pb-4">
                                        <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                            <ImageIcon className="size-5" />
                                            <CardTitle className="text-base font-bold">Logos & Favicon</CardTitle>
                                        </div>
                                        <CardDescription className="text-xs">
                                            Upload or specify URLs for website logo imagery and favicons.
                                        </CardDescription>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="space-y-1.5">
                                            <Label htmlFor="logo" className="text-xs font-semibold">
                                                Light Theme Logo URL
                                            </Label>
                                            <Input
                                                id="logo"
                                                placeholder="https://example.com/logo.png"
                                                value={form.data.logo}
                                                onChange={(e) => form.setData('logo', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="logo_dark" className="text-xs font-semibold">
                                                Dark Theme Logo URL
                                            </Label>
                                            <Input
                                                id="logo_dark"
                                                placeholder="https://example.com/logo-dark.png"
                                                value={form.data.logo_dark}
                                                onChange={(e) => form.setData('logo_dark', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="favicon" className="text-xs font-semibold">
                                                Favicon URL (.ico / .png)
                                            </Label>
                                            <Input
                                                id="favicon"
                                                placeholder="https://example.com/favicon.ico"
                                                value={form.data.favicon}
                                                onChange={(e) => form.setData('favicon', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <Separator className="my-2" />

                                        <div className="space-y-1.5">
                                            <Label htmlFor="copyright_text" className="text-xs font-semibold">
                                                Footer Copyright Notice
                                            </Label>
                                            <Input
                                                id="copyright_text"
                                                value={form.data.copyright_text}
                                                onChange={(e) => form.setData('copyright_text', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>

                            <div className="lg:col-span-4 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card">
                                    <CardHeader className="pb-3">
                                        <CardTitle className="text-sm font-bold">Logo Preview</CardTitle>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="p-4 rounded-lg bg-muted/40 border border-sidebar-border flex flex-col items-center justify-center min-h-32 text-center">
                                            {form.data.logo ? (
                                                <img
                                                    src={form.data.logo}
                                                    alt="Logo preview"
                                                    className="max-h-16 object-contain"
                                                    onError={(e) => {
                                                        (e.target as HTMLElement).style.display = 'none';
                                                    }}
                                                />
                                            ) : (
                                                <div className="flex flex-col items-center gap-1.5 text-muted-foreground text-xs">
                                                    <ImageIcon className="size-8 text-muted-foreground/50" />
                                                    <span>No logo URL provided</span>
                                                </div>
                                            )}
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>
                        </div>
                    )}

                    {/* Tab 3: SEO & Metadata */}
                    {activeTab === 'seo' && (
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div className="lg:col-span-8 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                                    <CardHeader className="pb-4">
                                        <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                            <Globe className="size-5" />
                                            <CardTitle className="text-base font-bold">Search Engine Optimization (SEO)</CardTitle>
                                        </div>
                                        <CardDescription className="text-xs">
                                            Default page titles, meta descriptions, and keywords for search engine indexing.
                                        </CardDescription>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="space-y-1.5">
                                            <Label htmlFor="meta_title" className="text-xs font-semibold">
                                                Default Meta Title
                                            </Label>
                                            <Input
                                                id="meta_title"
                                                value={form.data.meta_title}
                                                onChange={(e) => form.setData('meta_title', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="meta_keywords" className="text-xs font-semibold">
                                                Meta Keywords (Comma separated)
                                            </Label>
                                            <Input
                                                id="meta_keywords"
                                                value={form.data.meta_keywords}
                                                onChange={(e) => form.setData('meta_keywords', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="meta_description" className="text-xs font-semibold">
                                                Meta Description
                                            </Label>
                                            <textarea
                                                id="meta_description"
                                                rows={4}
                                                value={form.data.meta_description}
                                                onChange={(e) => form.setData('meta_description', e.target.value)}
                                                className="w-full rounded-md border border-input bg-transparent px-3 py-2 text-xs shadow-xs placeholder:text-muted-foreground focus-visible:outline-hidden focus-visible:ring-1 focus-visible:ring-ring"
                                            />
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>

                            <div className="lg:col-span-4 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card">
                                    <CardHeader className="pb-3">
                                        <CardTitle className="text-sm font-bold">SERP Preview</CardTitle>
                                    </CardHeader>
                                    <CardContent className="space-y-2 text-xs">
                                        <p className="text-blue-600 dark:text-blue-400 font-semibold text-sm truncate">
                                            {form.data.meta_title || 'LearnersMall'}
                                        </p>
                                        <p className="text-emerald-700 dark:text-emerald-400 font-mono text-[11px] truncate">
                                            https://learnersmall.com
                                        </p>
                                        <p className="text-muted-foreground text-[11px] line-clamp-3">
                                            {form.data.meta_description || 'No description set.'}
                                        </p>
                                    </CardContent>
                                </Card>
                            </div>
                        </div>
                    )}

                    {/* Tab 4: Social Media */}
                    {activeTab === 'social' && (
                        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <div className="lg:col-span-8 space-y-6">
                                <Card className="border border-sidebar-border/70 bg-card shadow-xs">
                                    <CardHeader className="pb-4">
                                        <div className="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold">
                                            <Share2 className="size-5" />
                                            <CardTitle className="text-base font-bold">Social Media Handles</CardTitle>
                                        </div>
                                        <CardDescription className="text-xs">
                                            Connect social media profiles displayed in footer and communication templates.
                                        </CardDescription>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div className="space-y-1.5">
                                                <Label htmlFor="facebook_url" className="text-xs font-semibold">
                                                    Facebook Profile / Page
                                                </Label>
                                                <Input
                                                    id="facebook_url"
                                                    placeholder="https://facebook.com/learnersmall"
                                                    value={form.data.facebook_url}
                                                    onChange={(e) => form.setData('facebook_url', e.target.value)}
                                                    className="h-10 text-xs"
                                                />
                                            </div>

                                            <div className="space-y-1.5">
                                                <Label htmlFor="twitter_url" className="text-xs font-semibold">
                                                    Twitter / X Handle
                                                </Label>
                                                <Input
                                                    id="twitter_url"
                                                    placeholder="https://x.com/learnersmall"
                                                    value={form.data.twitter_url}
                                                    onChange={(e) => form.setData('twitter_url', e.target.value)}
                                                    className="h-10 text-xs"
                                                />
                                            </div>

                                            <div className="space-y-1.5">
                                                <Label htmlFor="instagram_url" className="text-xs font-semibold">
                                                    Instagram URL
                                                </Label>
                                                <Input
                                                    id="instagram_url"
                                                    placeholder="https://instagram.com/learnersmall"
                                                    value={form.data.instagram_url}
                                                    onChange={(e) => form.setData('instagram_url', e.target.value)}
                                                    className="h-10 text-xs"
                                                />
                                            </div>

                                            <div className="space-y-1.5">
                                                <Label htmlFor="linkedin_url" className="text-xs font-semibold">
                                                    LinkedIn Company URL
                                                </Label>
                                                <Input
                                                    id="linkedin_url"
                                                    placeholder="https://linkedin.com/company/learnersmall"
                                                    value={form.data.linkedin_url}
                                                    onChange={(e) => form.setData('linkedin_url', e.target.value)}
                                                    className="h-10 text-xs"
                                                />
                                            </div>
                                        </div>

                                        <div className="space-y-1.5">
                                            <Label htmlFor="youtube_url" className="text-xs font-semibold">
                                                YouTube Channel URL
                                            </Label>
                                            <Input
                                                id="youtube_url"
                                                placeholder="https://youtube.com/@learnersmall"
                                                value={form.data.youtube_url}
                                                onChange={(e) => form.setData('youtube_url', e.target.value)}
                                                className="h-10 text-xs"
                                            />
                                        </div>
                                    </CardContent>
                                </Card>
                            </div>
                        </div>
                    )}

                    {/* Bottom Save Action Bar */}
                    <div className="flex items-center justify-end gap-3 pt-4 border-t border-sidebar-border">
                        <Button
                            type="submit"
                            disabled={form.processing}
                            className="h-10 px-6 text-xs bg-indigo-600 hover:bg-indigo-700 text-white gap-2 shadow-sm font-semibold"
                        >
                            {form.processing ? (
                                <>
                                    <RefreshCw className="size-4 animate-spin" />
                                    Saving...
                                </>
                            ) : (
                                <>
                                    <Save className="size-4" />
                                    Save Settings
                                </>
                            )}
                        </Button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
