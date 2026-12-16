@extends('layouts.main')
@section('content')
  <!-- Hero Section -->
    <section class="hero-section position-relative py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-text z-1">
                    <div class="text-uppercase text-teal fw-bold mb-2 tracking-wide fs-7">
                        Learn &bull; Grow &bull; Achieve
                    </div>
                    <h1 class="display-4 fw-bold text-primary-dark mb-4">
                        Your Learning <br> Journey Starts <span class="text-teal">Here</span>
                    </h1>
                    <p class="lead text-muted mb-4 fs-6 pe-lg-5">
                        Access high-quality courses, learn at your own pace, and build a brighter future with
                        Learnersmall.
                    </p>
                    <div class="search-box bg-white p-2 rounded-pill shadow-sm d-flex align-items-center mb-4">
                        <i class="fa-solid fa-search text-muted ms-3 me-2"></i>
                        <input type="text" class="form-control border-0 shadow-none"
                            placeholder="Search for courses, topics or skills...">
                        <button class="btn btn-teal rounded-pill px-4">Search</button>
                    </div>
                    <div class="hero-features d-flex flex-wrap gap-4 text-muted fs-7 fw-medium">
                        <div class="d-flex align-items-center"><i
                                class="fa-solid fa-circle-play text-teal me-2 fs-5"></i> Video Lessons</div>
                        <div class="d-flex align-items-center"><i
                                class="fa-solid fa-certificate text-teal me-2 fs-5"></i> Certificate of Completion</div>
                        <div class="d-flex align-items-center"><i class="fa-solid fa-clock text-teal me-2 fs-5"></i>
                            Learn Anytime, Anywhere</div>
                    </div>
                </div>
                <div class="col-lg-6 position-relative mt-5 mt-lg-0 text-center">
                    <div class="hero-image-wrapper position-relative d-inline-block">
                        <img src="https://images.unsplash.com/photo-1517672651691-24622a91b550?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Student learning" class="img-fluid rounded-4 shadow-lg hero-img">
                        <div class="floating-text position-absolute text-primary-dark fw-bold h4 signature-font">
                            Better Skills<br>Brighter Future
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services / Features Mini -->
    <section class="features-mini py-5 bg-white">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="feature-icon mb-3 text-teal bg-light-teal rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-book-open fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-primary-dark">Expert Instructors</h6>
                    <p class="text-muted fs-7">Learn from industry experts and professionals</p>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="feature-icon mb-3 text-primary-dark bg-light-blue rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-play fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-primary-dark">Interactive Learning</h6>
                    <p class="text-muted fs-7">Engaging videos, quizzes and practical assignments</p>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="feature-icon mb-3 text-teal bg-light-teal rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-award fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-primary-dark">Certification</h6>
                    <p class="text-muted fs-7">Get recognized with in-demand certifications</p>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="feature-icon mb-3 text-primary-dark bg-light-blue rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-mobile-screen fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-primary-dark">Learn Anywhere</h6>
                    <p class="text-muted fs-7">Access your courses on any device</p>
                </div>
                <div class="col-lg col-md-4 col-sm-6">
                    <div class="feature-icon mb-3 text-teal bg-light-teal rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-headset fs-3"></i>
                    </div>
                    <h6 class="fw-bold text-primary-dark">Dedicated Support</h6>
                    <p class="text-muted fs-7">Our team is always here to help you</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Courses -->
    <section class="popular-courses py-5 bg-light-gray">
        <div class="container py-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-3">
                    <div class="text-uppercase text-teal fw-bold mb-2 tracking-wide fs-7">Popular Courses</div>
                    <h2 class="fw-bold text-primary-dark mb-3">Explore Our Most Popular Courses</h2>
                    <p class="text-muted fs-7 mb-4">Choose from a wide range of courses designed to help you build
                        in-demand skills and achieve your goals.</p>
                    <a href="#" class="btn btn-teal rounded-pill px-4">View All Courses <i
                            class="fa-solid fa-arrow-right ms-2"></i></a>
                </div>
                <div class="col-lg-9">
                    <div class="row g-4">
                        <!-- Course 1 -->
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden course-card">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60"
                                        class="card-img-top" alt="Web Dev">
                                    <span
                                        class="badge bg-teal position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">Bestseller</span>
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold text-primary-dark fs-6">Web Development with Laravel
                                    </h5>
                                    <div class="d-flex gap-3 text-muted fs-7 mb-3 mt-3">
                                        <span><i class="fa-regular fa-file-lines me-1"></i> 12 Modules</span>
                                        <span><i class="fa-regular fa-clock me-1"></i> 10.5 Hours</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fa-solid fa-star text-warning me-1"></i>
                                        <span class="fw-bold me-1 text-primary-dark">4.8</span>
                                        <span class="text-muted fs-7">(2.3k reviews)</span>
                                    </div>
                                    <div
                                        class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                        <h4 class="fw-bold text-primary-dark mb-0">$49</h4>
                                        <a href="#" class="btn btn-outline-teal rounded-pill px-4 fs-7 fw-medium">Enroll
                                            Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Course 2 -->
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden course-card">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60"
                                        class="card-img-top" alt="Data Analysis">
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold text-primary-dark fs-6">Data Analysis with Excel</h5>
                                    <div class="d-flex gap-3 text-muted fs-7 mb-3 mt-3">
                                        <span><i class="fa-regular fa-file-lines me-1"></i> 10 Modules</span>
                                        <span><i class="fa-regular fa-clock me-1"></i> 8.5 Hours</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fa-solid fa-star text-warning me-1"></i>
                                        <span class="fw-bold me-1 text-primary-dark">4.7</span>
                                        <span class="text-muted fs-7">(1.8k reviews)</span>
                                    </div>
                                    <div
                                        class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                        <h4 class="fw-bold text-primary-dark mb-0">$39</h4>
                                        <a href="#" class="btn btn-outline-teal rounded-pill px-4 fs-7 fw-medium">Enroll
                                            Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Course 3 -->
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden course-card">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60"
                                        class="card-img-top" alt="Digital Marketing">
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold text-primary-dark fs-6">Digital Marketing Fundamentals
                                    </h5>
                                    <div class="d-flex gap-3 text-muted fs-7 mb-3 mt-3">
                                        <span><i class="fa-regular fa-file-lines me-1"></i> 8 Modules</span>
                                        <span><i class="fa-regular fa-clock me-1"></i> 6.5 Hours</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fa-solid fa-star text-warning me-1"></i>
                                        <span class="fw-bold me-1 text-primary-dark">4.6</span>
                                        <span class="text-muted fs-7">(1.2k reviews)</span>
                                    </div>
                                    <div
                                        class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                                        <h4 class="fw-bold text-primary-dark mb-0">$29</h4>
                                        <a href="#" class="btn btn-outline-teal rounded-pill px-4 fs-7 fw-medium">Enroll
                                            Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works py-5 bg-white">
        <div class="container py-5 text-center">
            <div class="text-uppercase text-teal fw-bold mb-2 tracking-wide fs-7">How It Works</div>
            <h2 class="fw-bold text-primary-dark mb-5">Get Started in 3 Simple Steps</h2>

            <div class="row position-relative z-1 pt-4">
                <div class="col-md-4 mb-4 mb-md-0 position-relative step-item">
                    <div
                        class="step-icon bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center text-teal mb-4 position-relative z-2">
                        <i class="fa-solid fa-user-plus fs-2"></i>
                        <span
                            class="step-number position-absolute bg-teal text-white rounded-circle d-flex align-items-center justify-content-center fw-bold">1</span>
                    </div>
                    <h5 class="fw-bold text-primary-dark">Create Your Account</h5>
                    <p class="text-muted fs-7 px-xl-4">Sign up in just a few seconds and get access to our platform.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 position-relative step-item">
                    <div
                        class="step-icon bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center text-primary-dark mb-4 position-relative z-2">
                        <i class="fa-solid fa-book-open-reader fs-2"></i>
                        <span
                            class="step-number position-absolute bg-teal text-white rounded-circle d-flex align-items-center justify-content-center fw-bold">2</span>
                    </div>
                    <h5 class="fw-bold text-primary-dark">Choose a Course</h5>
                    <p class="text-muted fs-7 px-xl-4">Browse from our wide range of courses and pick what you love.</p>
                </div>
                <div class="col-md-4 position-relative step-item">
                    <div
                        class="step-icon bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center text-teal mb-4 position-relative z-2">
                        <i class="fa-solid fa-graduation-cap fs-2"></i>
                        <span
                            class="step-number position-absolute bg-teal text-white rounded-circle d-flex align-items-center justify-content-center fw-bold">3</span>
                    </div>
                    <h5 class="fw-bold text-primary-dark">Start Learning</h5>
                    <p class="text-muted fs-7 px-xl-4">Learn at your own pace and track your progress.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5 text-white position-relative overflow-hidden bg-primary-dark">
        <!-- Abstract squares pattern via CSS -->
        <div class="container py-4 position-relative z-1">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0 border-end border-light border-opacity-25">
                    <i class="fa-solid fa-users fs-2 mb-3 text-teal"></i>
                    <h2 class="fw-bold mb-1">25,000+</h2>
                    <p class="mb-0 fs-7 text-light text-opacity-75">Happy Learners</p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0 border-end-md border-light border-opacity-25">
                    <i class="fa-solid fa-book-bookmark fs-2 mb-3 text-teal"></i>
                    <h2 class="fw-bold mb-1">500+</h2>
                    <p class="mb-0 fs-7 text-light text-opacity-75">Expert-Led Courses</p>
                </div>
                <div class="col-md-3 col-6 border-end border-light border-opacity-25">
                    <i class="fa-solid fa-award fs-2 mb-3 text-teal"></i>
                    <h2 class="fw-bold mb-1">98%</h2>
                    <p class="mb-0 fs-7 text-light text-opacity-75">Course Completion Rate</p>
                </div>
                <div class="col-md-3 col-6">
                    <i class="fa-regular fa-star fs-2 mb-3 text-teal"></i>
                    <h2 class="fw-bold mb-1">4.8/5</h2>
                    <p class="mb-0 fs-7 text-light text-opacity-75">Average Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials py-5 bg-light-gray position-relative">
        <div class="container py-5 text-center">
            <div class="text-uppercase text-teal fw-bold mb-2 tracking-wide fs-7">What Our Learners Say</div>
            <h2 class="fw-bold text-primary-dark mb-5">Real Stories, Real Success</h2>

            <div class="position-relative px-lg-5">
                <button
                    class="btn btn-white rounded-circle shadow-sm position-absolute top-50 start-0 translate-middle-y z-2 owl-prev-custom"
                    style="width: 45px; height: 45px;"><i class="fa-solid fa-angle-left"></i></button>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 text-start p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                    alt="User" class="rounded-circle me-3"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold text-primary-dark mb-0">Priya Sharma</h6>
                                    <p class="text-muted fs-8 mb-1">Student</p>
                                    <div class="text-warning fs-8">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted fs-7 mb-0">"Learnersmall made learning so easy and flexible. The
                                courses are well structured and the support team is amazing!"</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 text-start p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                    alt="User" class="rounded-circle me-3"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold text-primary-dark mb-0">Rohan Mehta</h6>
                                    <p class="text-muted fs-8 mb-1">Working Professional</p>
                                    <div class="text-warning fs-8">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted fs-7 mb-0">"I upgraded my skills while working full-time. The platform
                                is simple, effective and very user-friendly."</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 text-start p-4 h-100">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                    alt="User" class="rounded-circle me-3"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold text-primary-dark mb-0">Sneha Das</h6>
                                    <p class="text-muted fs-8 mb-1">Graduate</p>
                                    <div class="text-warning fs-8">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted fs-7 mb-0">"The certification helped me get a better job. I highly
                                recommend Learnersmall to anyone who wants to learn and grow."</p>
                        </div>
                    </div>
                </div>

                <button
                    class="btn btn-white rounded-circle shadow-sm position-absolute top-50 end-0 translate-middle-y z-2 owl-next-custom"
                    style="width: 45px; height: 45px;"><i class="fa-solid fa-angle-right"></i></button>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-white">
        <div class="container pb-5">
            <div
                class="bg-light-teal rounded-4 p-5 d-flex flex-column flex-md-row align-items-center justify-content-between position-relative overflow-hidden">
                <!-- Decorative elements -->
                <div class="position-absolute start-0 bottom-0 ms-4 mb-4 text-teal opacity-25">
                    <i class="fa-solid fa-book-open-reader" style="font-size: 8rem;"></i>
                </div>

                <div class="d-flex align-items-center position-relative z-1 mb-4 mb-md-0">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-teal shadow-sm me-4"
                        style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-book-open-reader fs-2"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-primary-dark mb-1">Ready to Build Your Future?</h3>
                        <p class="text-muted mb-0">Join thousands of learners and start your journey today.</p>
                    </div>
                </div>
                <div class="position-relative z-1">
                    <a href="#" class="btn btn-teal rounded-pill px-5 py-3 fw-bold">Get Started <i
                            class="fa-solid fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>

@endsection
@section('script')
@endsection