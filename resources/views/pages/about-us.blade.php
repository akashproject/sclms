@extends('layouts.main')
@section('content')
<!-- Hero Header Section -->
<section class="about-hero">
    <div class="container text-center py-4">
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mb-3">
            <ol class="breadcrumb breadcrumb-custom mb-0">
                <li class="breadcrumb-item"><a href="{{ route('website') }}"><i class="fa-solid fa-house me-1"></i> Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </nav>
        <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Empowering Your Career Journey</span>
        <h1 class="display-4 fw-bold text-white mb-3">About Learnersmall</h1>
        <p class="lead text-white-50 mx-auto fs-6" style="max-width: 750px;">
            India’s premier practical learning ecosystem for Accounts, Finance, GST, Tally & Tax Compliance. 
            Transforming learners into industry-ready accounting professionals.
        </p>
    </div>
</section>

<!-- Our Story & Mission Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <!-- Left Image Stack -->
            <div class="col-lg-6">
                <div class="about-image-stack pe-lg-4">
                    <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Learnersmall Classroom & Practical Training" 
                         class="about-image-main">
                    
                    <div class="about-experience-badge d-flex align-items-center gap-3">
                        <div class="bg-teal text-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                            <i class="fa-solid fa-award fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-primary-dark">10+ Years</h4>
                            <span class="text-muted fs-7">Excellence in Skill Education</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6">
                <div class="text-uppercase text-teal fw-bold mb-2 tracking-wide fs-7">Our Vision & Mission</div>
                <h2 class="display-6 fw-bold text-primary-dark mb-4">Bridging the Gap Between Classroom Theory & Corporate Realities</h2>
                <p class="text-muted mb-4 fs-6">
                    Founded with a passion to democratize career-oriented finance education, <strong>Learnersmall</strong> provides practical, hands-on training for students, accounting professionals, and enterprise institutes across India.
                </p>
                <p class="text-muted mb-4 fs-6">
                    Unlike traditional academic routes, our curriculum is meticulously crafted by practicing Chartered Accountants, GST practitioners, and finance leaders. We focus on real-world GST portal filings, Tally Prime accounting, TDS returns, and corporate balance sheet finalization.
                </p>

                <!-- Core Mission Bullets -->
                <div class="row g-3 pt-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-light-teal text-teal rounded-circle p-2 d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px; flex-shrink: 0;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary-dark mb-1">Practical Skill Training</h6>
                                <p class="text-muted fs-7 mb-0">Learn on real GST & Tally simulation environments.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-light-blue text-primary-dark rounded-circle p-2 d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px; flex-shrink: 0;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary-dark mb-1">Verified Certifications</h6>
                                <p class="text-muted fs-7 mb-0">Gain industry-recognized credentials to boost your CV.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-light-blue text-primary-dark rounded-circle p-2 d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px; flex-shrink: 0;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary-dark mb-1">Institute Empowerment</h6>
                                <p class="text-muted fs-7 mb-0">Empowering training centers with unified LMS tools.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-light-teal text-teal rounded-circle p-2 d-flex align-items-center justify-content-center mt-1" style="width: 36px; height: 36px; flex-shrink: 0;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary-dark mb-1">Placement Support</h6>
                                <p class="text-muted fs-7 mb-0">Direct recruiter access & career guidance support.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Statistics Counter Banner -->
<section class="py-4">
    <div class="container">
        <div class="stats-banner">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-number mb-1">50,000+</div>
                    <div class="text-white-75 fw-medium fs-7">Certified Students</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number mb-1">150+</div>
                    <div class="text-white-75 fw-medium fs-7">Expert-Led Courses</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number mb-1">100+</div>
                    <div class="text-white-75 fw-medium fs-7">Partner Institutes</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number mb-1">98%</div>
                    <div class="text-white-75 fw-medium fs-7">Career Success Rate</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Learnersmall (Core Pillars) -->
<section class="py-5 bg-light-gray">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Why Learnersmall</span>
            <h2 class="display-6 fw-bold text-primary-dark">What Makes Us Stand Out</h2>
            <p class="text-muted mx-auto fs-6" style="max-width: 650px;">
                Designed specifically for accountants, tax consultants, finance managers, and ambitious learners.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-teal text-teal">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Live Practical Simulations</h5>
                    <p class="text-muted fs-7 mb-0">
                        Practice return filing on actual portals for GST, TDS, E-Way Bills, and Income Tax without risking client data.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-blue text-primary-dark">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Learn from CAs & Experts</h5>
                    <p class="text-muted fs-7 mb-0">
                        Instructors with decades of practical industry experience mentor you through real-world case studies and live doubt sessions.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-teal text-teal">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Tally & ERP Mastery</h5>
                    <p class="text-muted fs-7 mb-0">
                        Master Tally Prime, SAP FICO, Excel for Finance, and modern cloud accounting software used by top corporates.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-blue text-primary-dark">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Multi-Tenant Institute Ecosystem</h5>
                    <p class="text-muted fs-7 mb-0">
                        Our platform empowers training institutes to host their courses, manage students, issue certificates, and track progress effortlessly.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-teal text-teal">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Flexible Lifetime Access</h5>
                    <p class="text-muted fs-7 mb-0">
                        Study at your own pace with 24/7 access to high-definition video lectures, study materials, and mobile learning options.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="pillar-card">
                    <div class="pillar-icon bg-light-blue text-primary-dark">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <h5 class="fw-bold text-primary-dark mb-3">Job Placement Assistance</h5>
                    <p class="text-muted fs-7 mb-0">
                        Get noticed by leading audit firms, corporate finance divisions, and tax consultancies with our dedicated career support.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Our Foundation</span>
                <h2 class="display-6 fw-bold text-primary-dark mb-4">Values That Drive Every Course We Build</h2>
                <p class="text-muted mb-4 fs-6">
                    At Learnersmall, our core philosophy centers around integrity, practical relevance, and student empowerment. We measure our success solely by the career milestones achieved by our learners.
                </p>
                <a href="#" class="btn btn-teal rounded-pill px-4 py-2">Explore Our Courses <i class="fa-solid fa-arrow-right ms-2 fs-8"></i></a>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="value-box">
                            <h5 class="fw-bold text-primary-dark mb-2"><i class="fa-solid fa-shield-heart text-teal me-2"></i> Integrity</h5>
                            <p class="text-muted fs-7 mb-0">Delivering accurate, updated tax regulations and transparent educational guidance.</p>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="value-box">
                            <h5 class="fw-bold text-primary-dark mb-2"><i class="fa-solid fa-lightbulb text-teal me-2"></i> Innovation</h5>
                            <p class="text-muted fs-7 mb-0">Continuously updating software tutorials according to latest government tax notifications.</p>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="value-box">
                            <h5 class="fw-bold text-primary-dark mb-2"><i class="fa-solid fa-users-gear text-teal me-2"></i> Accessibility</h5>
                            <p class="text-muted fs-7 mb-0">Making premium quality professional education affordable and available nationwide.</p>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="value-box">
                            <h5 class="fw-bold text-primary-dark mb-2"><i class="fa-solid fa-chart-line text-teal me-2"></i> Growth</h5>
                            <p class="text-muted fs-7 mb-0">Focusing on measurable career advancements and tangible salary hikes for graduates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leadership & Expert Mentors Section -->
<section class="py-5 bg-light-gray">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-uppercase text-teal fw-bold tracking-wide fs-7 d-block mb-2">Expert Team</span>
            <h2 class="display-6 fw-bold text-primary-dark">Meet Our Senior Mentors</h2>
            <p class="text-muted mx-auto fs-6" style="max-width: 600px;">
                Learn directly from experienced Chartered Accountants, Senior Tax Consultants, and Finance Strategists.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="team-card text-center">
                    <div class="team-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="CA Rajesh Sharma">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-primary-dark mb-1">CA Rajesh Sharma</h6>
                        <small class="text-teal fw-semibold fs-8 d-block mb-2">Head of Taxation & GST</small>
                        <p class="text-muted fs-8 mb-0">15+ years experience in Corporate Audit & Advisory.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-card text-center">
                    <div class="team-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Priya Verma">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-primary-dark mb-1">Priya Verma</h6>
                        <small class="text-teal fw-semibold fs-8 d-block mb-2">Tally & ERP Lead Specialist</small>
                        <p class="text-muted fs-8 mb-0">Certified Tally Master Trainer & Business Consultant.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-card text-center">
                    <div class="team-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Amitabh Mukherjee">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-primary-dark mb-1">Amitabh Mukherjee</h6>
                        <small class="text-teal fw-semibold fs-8 d-block mb-2">Corporate Finance Strategist</small>
                        <p class="text-muted fs-8 mb-0">Ex-Financial Controller & Investment Analyst.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="team-card text-center">
                    <div class="team-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sunita Rao">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-primary-dark mb-1">Sunita Rao</h6>
                        <small class="text-teal fw-semibold fs-8 d-block mb-2">Academic Operations Director</small>
                        <p class="text-muted fs-8 mb-0">Spearheading LMS Quality & Institute Partnerships.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call To Action Banner -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="cta-banner text-center py-5">
            <h2 class="display-6 fw-bold text-primary-dark mb-3">Ready to Take Your Finance Career to the Next Level?</h2>
            <p class="text-muted fs-6 mx-auto mb-4" style="max-width: 650px;">
                Join thousands of successful graduates working in top accounting firms, MNCs, and financial institutions across the nation.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="#" class="btn btn-teal rounded-pill px-5 py-3 fw-bold">
                    Explore All Courses <i class="fa-solid fa-graduation-cap ms-2"></i>
                </a>
                <a href="#" class="btn btn-outline-primary-dark rounded-pill px-5 py-3 fw-bold">
                    Contact Us <i class="fa-solid fa-envelope ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection