<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Institute;
use App\Models\Module;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AccountsCourseSeeder extends Seeder
{
    /**
     * Seed the "Accounts Course" combined with Advance Excel, Tally, GST, and SAP modules
     * along with standalone Single-Module Courses and PDF/Video chapters.
     */
    public function run(): void
    {
        $institute = Institute::where('subdomain', 'icaeduskillls')->first()
            ?? Institute::first()
            ?? Institute::create([
                'name' => 'ICA Edu Skills',
                'subdomain' => 'icaeduskillls',
                'is_active' => true,
            ]);

        $moduleDefinitions = [
            [
                'code' => 'MOD-ADV-EXCEL',
                'title' => 'Advance Excel',
                'description' => 'Master dynamic formulas, XLOOKUP, Pivot Tables, MIS dashboards, data cleaning, and automation workflows.',
                'price' => 2999.00,
                'chapters' => [
                    [
                        'title' => 'Excel Interface, Data Cleaning & Logical Formulas',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4',
                        'duration_minutes' => 25,
                        'is_preview' => true,
                        'description' => 'Hands-on walkthrough of IF, IFS, COUNTIFS, SUMIFS, text cleanup, and formatting rules.',
                    ],
                    [
                        'title' => 'VLOOKUP, XLOOKUP & INDEX-MATCH Mastery',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
                        'duration_minutes' => 35,
                        'is_preview' => false,
                        'description' => 'Cross-sheet reconciliation and multi-criteria lookup techniques for accounting datasets.',
                    ],
                    [
                        'title' => 'Advance Excel Formulas & Shortcut Cheat Sheet',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'advance-excel-cheat-sheet.pdf',
                        'duration_minutes' => 20,
                        'is_preview' => true,
                        'description' => 'Printable keyboard shortcuts, formula syntax reference, and real business examples.',
                    ],
                    [
                        'title' => 'Pivot Tables, MIS Reporting & Conditional Formatting Workbook',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'excel-mis-reporting-workbook.pdf',
                        'duration_minutes' => 30,
                        'is_preview' => false,
                        'description' => 'Step-by-step practice exercises for corporate finance MIS dashboards.',
                    ],
                ],
            ],
            [
                'code' => 'MOD-TALLY',
                'title' => 'Tally',
                'description' => 'Practical computerized accounting with TallyPrime covering ledgers, vouchers, inventory, TDS, payroll, and bank reconciliation.',
                'price' => 3499.00,
                'chapters' => [
                    [
                        'title' => 'Company Creation, Groups, Ledgers & Voucher Entry',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
                        'duration_minutes' => 30,
                        'is_preview' => true,
                        'description' => 'Complete double-entry bookkeeping setup and day-to-day voucher recording in TallyPrime.',
                    ],
                    [
                        'title' => 'Inventory Management, Godowns & Purchase/Sales Cycle',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoy.mp4',
                        'duration_minutes' => 40,
                        'is_preview' => false,
                        'description' => 'Stock groups, batch tracking, purchase orders, delivery notes, and invoicing.',
                    ],
                    [
                        'title' => 'TallyPrime Voucher Shortcuts & Finalization Guide',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'tallyprime-vouchers-manual.pdf',
                        'duration_minutes' => 25,
                        'is_preview' => true,
                        'description' => 'Reference manual covering Balance Sheet, Profit & Loss, and Trial Balance schedules.',
                    ],
                    [
                        'title' => 'TDS Deductions, Bank Reconciliation & Payroll Processing',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'tallyprime-tds-payroll-notes.pdf',
                        'duration_minutes' => 25,
                        'is_preview' => false,
                        'description' => 'Statutory compliance guide for TDS deductions, BRS setup, and salary register generation.',
                    ],
                ],
            ],
            [
                'code' => 'MOD-GST',
                'title' => 'GST',
                'description' => 'End-to-end Goods & Services Tax compliance including registration, ITC eligibility, e-invoicing, E-Way bills, and GST return filing.',
                'price' => 2999.00,
                'chapters' => [
                    [
                        'title' => 'GST Supply Rules, Registration & HSN/SAC Classification',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerMeltdowns.mp4',
                        'duration_minutes' => 28,
                        'is_preview' => true,
                        'description' => 'Understand CGST, SGST, IGST, taxable event rules, and HSN rate lookups.',
                    ],
                    [
                        'title' => 'Input Tax Credit (ITC) Rules & Tax Invoice Requirements',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'gst-itc-invoice-handbook.pdf',
                        'duration_minutes' => 22,
                        'is_preview' => false,
                        'description' => 'Section 16 & 17(5) ITC eligibility checklist and compliant invoice formats.',
                    ],
                    [
                        'title' => 'GSTR-1, GSTR-3B & Portal Reconciliation Live Walkthrough',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4',
                        'duration_minutes' => 42,
                        'is_preview' => false,
                        'description' => 'Practical GSTR-2B matching, B2B/B2C upload, tax payment, and return filing demo.',
                    ],
                    [
                        'title' => 'E-Way Bill & E-Invoicing Compliance Checklist',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'gst-eway-einvoice-checklist.pdf',
                        'duration_minutes' => 20,
                        'is_preview' => false,
                        'description' => 'IRN generation rules, transport exemptions, and penalty avoidance guide.',
                    ],
                ],
            ],
            [
                'code' => 'MOD-SAP',
                'title' => 'SAP',
                'description' => 'Enterprise ERP accounting with SAP FICO covering General Ledger, Accounts Payable, Accounts Receivable, Asset Accounting, and closing.',
                'price' => 5999.00,
                'chapters' => [
                    [
                        'title' => 'SAP FICO Enterprise Structure & Chart of Accounts',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WeAreGoingOnBullrun.mp4',
                        'duration_minutes' => 32,
                        'is_preview' => true,
                        'description' => 'Company code setup, fiscal year variant, posting period variant, and GL master records.',
                    ],
                    [
                        'title' => 'Accounts Payable (FI-AP), Accounts Receivable (FI-AR) & APP',
                        'type' => Chapter::TYPE_VIDEO,
                        'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/WhatCarCanYouGetForAGrand.mp4',
                        'duration_minutes' => 45,
                        'is_preview' => false,
                        'description' => 'Vendor/customer postings, automatic payment program, dunning, and clearing.',
                    ],
                    [
                        'title' => 'SAP FICO Essential T-Codes & Configuration Manual',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'sap-fico-tcodes-manual.pdf',
                        'duration_minutes' => 25,
                        'is_preview' => true,
                        'description' => 'Complete directory of end-user and configuration T-codes (FB50, FB60, FB70, F-53, F110).',
                    ],
                    [
                        'title' => 'Asset Accounting & Month-End Closing Procedures',
                        'type' => Chapter::TYPE_PDF,
                        'pdf_filename' => 'sap-asset-closing-guide.pdf',
                        'duration_minutes' => 30,
                        'is_preview' => false,
                        'description' => 'Depreciation runs, asset retirement transfers, and financial closing checklist.',
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($institute, $moduleDefinitions): void {
            $orderedModuleSync = [];

            foreach ($moduleDefinitions as $index => $definition) {
                $moduleSlug = Str::slug($definition['title']);

                $module = Module::updateOrCreate(
                    [
                        'institute_id' => $institute->id,
                        'code' => $definition['code'],
                    ],
                    [
                        'title' => $definition['title'],
                        'slug' => $moduleSlug,
                        'description' => $definition['description'],
                        'status' => 'active',
                    ]
                );

                // Sync the globally active Single-Module Course for this Module
                $standaloneCourse = Course::updateOrCreate(
                    [
                        'institute_id' => $institute->id,
                        'code' => $definition['code'],
                    ],
                    [
                        'course_type' => Course::TYPE_SINGLE_MODULE,
                        'title' => $definition['title'],
                        'slug' => $moduleSlug,
                        'excerpt' => Str::limit($definition['description'], 160),
                        'description' => '<p>'.e($definition['description']).'</p>',
                        'author_type' => 'institute',
                        'author_id' => $institute->id,
                        'author_name' => $institute->name,
                        'price' => $definition['price'],
                        'status' => 'published',
                    ]
                );

                $module->update(['standalone_course_id' => $standaloneCourse->id]);
                $standaloneCourse->modules()->sync([$module->id => ['order' => 1]]);

                foreach ($definition['chapters'] as $chapterOrder => $chapterData) {
                    $contentPath = null;
                    $videoUrl = null;

                    if ($chapterData['type'] === Chapter::TYPE_PDF) {
                        $relativePath = 'chapters/pdfs/'.$chapterData['pdf_filename'];
                        $this->ensureSamplePdfExists($relativePath, $definition['title'], $chapterData['title']);
                        $contentPath = '/storage/'.$relativePath;
                    } else {
                        $videoUrl = $chapterData['video_url'];
                    }

                    Chapter::updateOrCreate(
                        [
                            'module_id' => $module->id,
                            'title' => $chapterData['title'],
                        ],
                        [
                            'type' => $chapterData['type'],
                            'description' => $chapterData['description'],
                            'content_path' => $contentPath,
                            'video_url' => $videoUrl,
                            'duration_minutes' => $chapterData['duration_minutes'],
                            'order' => $chapterOrder + 1,
                            'is_preview' => $chapterData['is_preview'],
                        ]
                    );
                }

                $orderedModuleSync[$module->id] = ['order' => $index + 1];
            }

            // Combined Multi-Module "Accounts Course"
            $accountsCourse = Course::updateOrCreate(
                [
                    'institute_id' => $institute->id,
                    'code' => 'CRS-ACCOUNTS',
                ],
                [
                    'course_type' => Course::TYPE_MULTI_MODULE,
                    'title' => 'Accounts Course',
                    'slug' => 'accounts-course',
                    'excerpt' => 'Complete industry-ready Accounts Course combining Advance Excel, Tally, GST, and SAP modules.',
                    'description' => '<p>Comprehensive career-oriented <strong>Accounts Course</strong> structured into 4 core practical modules: <strong>Advance Excel</strong>, <strong>Tally</strong>, <strong>GST</strong>, and <strong>SAP</strong>. Designed for practical accounting, taxation, and ERP readiness.</p>',
                    'author_type' => 'institute',
                    'author_id' => $institute->id,
                    'author_name' => $institute->name,
                    'price' => 12999.00,
                    'status' => 'published',
                ]
            );

            $accountsCourse->modules()->sync($orderedModuleSync);
        });
    }

    /**
     * Write a valid minimal single-page PDF onto public storage if missing.
     */
    private function ensureSamplePdfExists(string $relativePath, string $moduleTitle, string $chapterTitle): void
    {
        if (Storage::disk('public')->exists($relativePath)) {
            return;
        }

        $safeText = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], "{$moduleTitle} - {$chapterTitle}");
        $streamContent = "BT /F1 14 Tf 50 740 Td ({$safeText}) Tj ET";
        $streamLength = strlen($streamContent);

        $pdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            ."4 0 obj << /Length {$streamLength} >> stream\n{$streamContent}\nendstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            ."xref\n0 6\n"
            ."0000000000 65535 f \n"
            ."0000000009 00000 n \n"
            ."0000000058 00000 n \n"
            ."0000000115 00000 n \n"
            ."0000000241 00000 n \n"
            ."0000000390 00000 n \n"
            ."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n460\n%%EOF\n";

        Storage::disk('public')->put($relativePath, $pdf);
    }
}
