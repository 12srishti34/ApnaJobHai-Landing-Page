<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApnaJobHai | Find Your Next Job</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Canonical tag: add after deploying the website --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<!-- Topbar -->
<div class="topbar">
    <div class="container d-flex justify-content-between flex-wrap gap-2">
        <span>Your next career opportunity starts here.</span>
        <span>Employers: Discover the right talent for your team.</span>
    </div>
</div>


<!-- Navigation -->
<nav class="navbar navbar-expand-lg" id="home">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="/">
            <img src="{{ asset('images/companies/apnajobhai.webp') }}"
                 alt="ApnaJobHai"
                 class="site-logo">
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <!-- Find Jobs Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#jobs" role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Find Jobs
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#jobs">Web Developer</a></li>
                        <li><a class="dropdown-item" href="#jobs">PHP / Laravel Developer</a></li>
                        <li><a class="dropdown-item" href="#jobs">Data Analyst</a></li>
                        <li><a class="dropdown-item" href="#jobs">Graphic Designer</a></li>
                        <li><a class="dropdown-item" href="#jobs">UI/UX Designer</a></li>
                        <li><a class="dropdown-item" href="#jobs">Digital Marketing</a></li>
                    </ul>
                </li>

                <!-- Categories Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#categories" role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Categories
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#categories">IT &amp; Software</a></li>
                        <li><a class="dropdown-item" href="#categories">Design &amp; Creative</a></li>
                        <li><a class="dropdown-item" href="#categories">Data &amp; Analytics</a></li>
                        <li><a class="dropdown-item" href="#categories">Marketing</a></li>
                        <li><a class="dropdown-item" href="#categories">Sales &amp; Business</a></li>
                        <li><a class="dropdown-item" href="#categories">HR &amp; Administration</a></li>
                    </ul>
                </li>

                <!-- Companies Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#companies" role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Companies
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#companies">Vedanta IAS Academy</a></li>
                        <li><a class="dropdown-item" href="#companies">SRM College of Education</a></li>
                        <li><a class="dropdown-item" href="#companies">Apna Job Hai Portal</a></li>
                        <li><a class="dropdown-item" href="#companies">Akash College of Education</a></li>
                        <li><a class="dropdown-item" href="#companies">BJS College</a></li>
                        <li><a class="dropdown-item" href="#companies">Guru Nanak Dev College of Education</a></li>
                        <li><a class="dropdown-item" href="#companies">Top College</a></li>
                        <li><a class="dropdown-item" href="#companies">AFTE Pvt. Ltd.</a></li>
                    </ul>
                </li>

                <!--Blogs-->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('blogs') }}">Blogs</a>
                </li>

                <!-- Career Tools Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#career-toolkit" role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Career Tools
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#career-toolkit">Resume Templates</a></li>
                        <li><a class="dropdown-item" href="#career-toolkit">Resume Building</a></li>
                        <li><a class="dropdown-item" href="#career-toolkit">Interview Preparation</a></li>
                        <li><a class="dropdown-item" href="#career-toolkit">Cover Letter Tips</a></li>
                        <li><a class="dropdown-item" href="#career-toolkit">Career Advice</a></li>
                    </ul>
                </li>

                <!-- Our Courses Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                       href="#course" role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Our Courses
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#course">Web Development</a></li>
                        <li><a class="dropdown-item" href="#course">PHP &amp; Laravel</a></li>
                        <li><a class="dropdown-item" href="#course">Data Analytics</a></li>
                        <li><a class="dropdown-item" href="#course">Graphic Design</a></li>
                        <li><a class="dropdown-item" href="#course">Digital Marketing</a></li>
                    </ul>
                </li>

                <!-- Explore Jobs Button -->
                <li class="nav-item">
                    <a class="nav-explore" href="#cities">Explore Jobs</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="jobs">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <div class="eyebrow">YOUR CAREER. YOUR FUTURE.</div>

                <h1>
                    Find a job that<br>
                    <span>moves you forward.</span>
                </h1>

                <p class="hero-description">
                    Explore career opportunities across cities, industries
                    and experience levels. Find your next role and take the
                    next step in your professional journey.
                </p>

                <form action="#" method="GET" class="search-box">
                    <div class="row align-items-center g-2">
                        <div class="col-md-5">
                            <div class="search-field">
                                <label>What job are you looking for?</label>
                                <input type="text" name="keyword"
                                    placeholder="e.g. Sales Executive">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="search-field">
                                <label>Preferred location</label>
                                <input type="text" name="location"
                                    placeholder="e.g. Delhi, Noida">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="search-button">
                                Search Jobs
                            </button>
                        </div>
                    </div>
                </form>

                <div class="popular-searches">
                    <strong>Popular:</strong>
                    <a href="#categories">Sales</a>
                    <a href="#categories">Telecaller</a>
                    <a href="#categories">Back Office</a>
                    <a href="#categories">HR</a>
                    <a href="#categories">Customer Service</a>
                </div>

                <div class="quick-stats">
                    <div class="stat">
                        <strong>All Levels</strong>
                        <span>Freshers to experienced</span>
                    </div>
                    <div class="stat">
                        <strong>Multiple Cities</strong>
                        <span>Find jobs near you</span>
                    </div>
                    <div class="stat">
                        <strong>Many Roles</strong>
                        <span>Explore career options</span>
                    </div>
                </div>
            </div>

            
<div class="col-lg-5">
    <div class="hero-photo-layout">

        <img
            src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85"
            alt="Professionals working together"
            class="hero-main-photo"
        >

        <img
            src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=500&q=85"
            alt="Team collaborating in an office"
            class="hero-small-photo"
        >

        <div class="hero-photo-caption">
            <i class="fa fa-briefcase"></i>
            <div>
                <strong>Your next opportunity</strong>
                <p>Start your career journey</p>
            </div>
        </div>

    </div>
</div>

<!-- Trust Strip -->
<section class="trust-strip">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="trust-item"><span>✓</span>Explore Multiple Industries</div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item"><span>✓</span>Discover Local Opportunities</div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item"><span>✓</span>Freshers &amp; Experienced</div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item"><span>✓</span>Candidate &amp; Employer Access</div>
            </div>
        </div>
    </div>
</section>

<!-- Career Toolkit -->
<section class="career-toolkit" id="career-toolkit">
    <div class="container">
        <div class="toolkit-heading">
            <h2>Your Career Toolkit</h2>
            <p>Everything you need to take the next step in your career.</p>
        </div>

        <div class="row g-3">
            <div class="col-md col-sm-6 col-12">
                <div class="toolkit-card">
                    <h3>Resume Maker</h3>
                    <p>Create a professional resume for your next job.</p>
                </div>
            </div>
            <div class="col-md col-sm-6 col-12">
                <div class="toolkit-card">
                    <h3>Career Quiz</h3>
                    <p>Discover your interests and strengths.</p>
                </div>
            </div>
            <div class="col-md col-sm-6 col-12">
                <div class="toolkit-card">
                    <h3>Interview Practice</h3>
                    <p>Prepare for commonly asked interview questions.</p>
                </div>
            </div>
            <div class="col-md col-sm-6 col-12">
                <div class="toolkit-card">
                    <h3>Career Guidance</h3>
                    <p>Explore career paths that match your goals.</p>
                </div>
            </div>
            <div class="col-md col-sm-6 col-12">
                <div class="toolkit-card">
                    <h3>AI Career Chatbot</h3>
                    <p>Get help with your career-related questions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Career Inquiry -->
<section class="career-inquiry">
    <div class="container">
        <div class="inquiry-heading">
            <h2>Career Inquiry</h2>
            <p>Have a question? Send us your inquiry.</p>
        </div>

       
<form action="{{ route('career-inquiry.store') }}" method="POST">
    @csrf

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Please check the form fields and try again.
        </div>
    @endif

    <div class="inquiry-cards">
        <div class="inquiry-card">
            <i class="fa fa-user"></i>
            <label for="inquiry-name">Name</label>
            <input type="text" id="inquiry-name" name="name"
                placeholder="Type here" value="{{ old('name') }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="inquiry-card">
            <i class="fa fa-envelope"></i>
            <label for="inquiry-email">Email</label>
            <input type="email" id="inquiry-email" name="email"
                placeholder="Type here" value="{{ old('email') }}" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="inquiry-card">
            <i class="fa fa-phone"></i>
            <label for="inquiry-mobile">Mobile Number</label>
            <input type="tel" id="inquiry-mobile" name="mobile"
                placeholder="Type here" value="{{ old('mobile') }}"
                pattern="[0-9]{10}" maxlength="10" required>
            @error('mobile')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="inquiry-card">
            <i class="fa fa-comment"></i>
            <label for="inquiry-message">Your Inquiry</label>
            <input type="text" id="inquiry-message" name="inquiry"
                placeholder="Type here" value="{{ old('inquiry') }}" required>
            @error('inquiry')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="inquiry-submit-card">
            <i class="fa fa-paper-plane"></i>
            <button type="submit">Submit Your Enquiry</button>
        </div>
      </div>
</form>
    </div>
</section>


<!-- Our Courses -->
<section class="course-section" id="course">
    <div class="container">
        <div class="courses-heading">
            <h2>Courses to Boost Your Career</h2>
            <p> Build skills for your future.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="course-card">
                    <div class="course-icon">
                        <img src="{{ asset('images/web.jpg') }}"
                        alt="Web Development">
                    </div>
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS, JavaScript, React and PHP to gain practical knowledge and build modern websites.</p>
                    <a href="#jobs" class="course-btn">Explore Course <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-12">
                <div class="course-card">
                    <div class="course-icon">
                        <img src="{{ asset('images/digital.jpg') }}"
                        alt="Digital Marketing">
                    </div>
                    <h3>Digital Marketing</h3>
                    <p>Learn SEO, social media marketing, content strategy and online advertising skills.</p>
                    <a href="#jobs" class="course-btn">Explore Course <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-12">
                <div class="course-card">
                    <div class="course-icon">
                        <img src="{{ asset('images/graphic.jpg') }}"
                        alt="Graphic Design">
                    </div>
                    <h3>Graphic Design</h3>
                    <p>Explore visual design, creative layouts, branding and design tools for digital content.</p>
                    <a href="#jobs" class="course-btn">Explore Course <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-12">
                <div class="course-card">
                    <div class="course-icon">
                       <img src="{{ asset('images/data.jpg') }}"
                        alt="Data Analytics">
                    </div>
                    <h3>Data Analytics</h3>
                    <p>Build your analytical skills and learn how to work with data, reports and insights.</p>
                    <a href="#jobs" class="course-btn">Explore Course <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Explore Jobs by City -->
<section class="city-section" id="cities">
    <div class="container">
        <div class="city-heading">
            <h2>Explore Jobs by City</h2>
            <p>Find opportunities in your preferred location.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/cityscape.png') }}" alt="Delhi location icon">
                    </div>
                    <h5>Delhi</h5>
                    <p>Explore local opportunities</p>
                    <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/smart-city.png') }}" alt="Noida location icon">
                    </div>
                    <h5>Noida</h5>
                    <p>Discover nearby jobs</p>
                    <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/city.png') }}" alt="Gurugram location icon">
                    </div>
                    <h5>Gurugram</h5>
                    <p>Explore career options</p>
                    <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/buildings.png') }}" alt="Jaipur location icon">
                    </div>
                    <h5>Jaipur</h5>
                    <p>Find your next opportunity</p>
                    <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/business.png') }}" alt="Lucknow location icon">
                    </div>
                    <h5>Lucknow</h5>
                    <p>Explore available roles</p>
                    <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
                <div class="city-card">
                    <div class="city-icon">
                        <img src="{{ asset('images/icons/building.png') }}" alt="More Cities location icon">
                    </div>
                    <h5>More Cities</h5>
                    <p>Discover more locations</p>
                    <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Companies Slider -->
<section class="companies-section" id="companies">
    <div class="container">
        <div class="companies-heading">
            <h2>Featured Companies Hiring Now</h2>
            <p>Explore companies and discover career opportunities.</p>
        </div>

        <div class="companies-slider">
            <button class="slider-arrow" type="button"
                aria-label="Previous companies" onclick="slideCompanies(-1)">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="companies-viewport" id="companiesViewport">
                <div class="companies-track">
                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/vedanta.png') }}" alt="Vedanta IAS Academy">
                        </div>
                        <h5>Vedanta IAS Academy</h5>
                        <p>Education and Training</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/srm.png') }}" alt="SRM College of Education">
                        </div>
                        <h5>SRM College of Education</h5>
                        <p>Education and Learning</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/apnajobhai.webp') }}" alt="Apna Job Hai Portal">
                        </div>
                        <h5>Apna Job Hai Portal</h5>
                        <p>Jobs and Recruitment</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/akash.jpg') }}" alt="Akash College of Education">
                        </div>
                        <h5>Akash College of Education</h5>
                        <p>Education and Training</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/bjs.jpg') }}" alt="BJS College">
                        </div>
                        <h5>BJS College</h5>
                        <p>Higher Education</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>

                    <div class="company-slide-card">
                        <div class="company-logo">
                            <img src="{{ asset('images/companies/AFTE.webp') }}" alt="AFTE Pvt. Ltd.">
                        </div>
                        <h5>AFTE Pvt. Ltd.</h5>
                        <p>Professional Opportunities</p>
                        <a href="#jobs">View Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <button class="slider-arrow" type="button"
                aria-label="Next companies" onclick="slideCompanies(1)">
                <i class="fa fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>


<!-- Popular Job Roles -->
<section class="roles-section" id="categories">
    <div class="container">

        <div class="roles-heading">
            <h2>What Kind of Role Do You Want?</h2>
            <p>Explore jobs according to your interests.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/discussion.png') }}" alt="Counsellor" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Counsellor</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/customer-service.png') }}" alt="Telecaller" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Telecaller</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/desk.png') }}" alt="HR Executive" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>HR Executive</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/receptionist.png') }}" alt="Office Receptionist" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Office Receptionist</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/open-file.png') }}" alt="Data Entry Operator" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Data Entry Operator</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/secretary.png') }}" alt="Office Assistant" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Office Assistant</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/teacher.png') }}" alt="Faculty" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Faculty</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <div class="role-card">
                    <div class="role-icon">
                        <img src="{{ asset('images/icons/ppsx.png') }}" alt="Documentation Support" class="role-img">
                    </div>
                    <div class="role-content">
                        <h5>Documentation Support</h5>
                        <a href="#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Resume Templates -->
<section class="resume-section" id="resume-templates">
    <div class="container">
        <div class="resume-heading">
            <h2>Choose Your Resume Template</h2>
            <p>Explore professional resume designs and create one that matches your career goals.</p>
        </div>

        <div class="row g-4">

            <!-- Simple Resume -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="resume-card">
                    <a href="https://www.canva.com/resumes/templates/simple/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-preview">
                        <img src="{{ asset('images/simple.png') }}"
                             alt="Simple Resume Template">
                        <span class="resume-overlay">
                            Explore Templates <i class="fa fa-arrow-right"></i>
                        </span>
                    </a>
                    <h5>Simple &amp; Clean</h5>
                    <p>Minimal and easy-to-read resumes for freshers.</p>
                    <a href="https://www.canva.com/resumes/templates/simple/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-btn">Explore Templates</a>
                </div>
            </div>

            <!-- Professional Resume -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="resume-card">
                    <a href="https://www.canva.com/resumes/templates/professional/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-preview">
                        <img src="{{ asset('images/professional.png') }}"
                             alt="Professional Resume Template">
                        <span class="resume-overlay">
                            Explore Templates <i class="fa fa-arrow-right"></i>
                        </span>
                    </a>
                    <h5>Professional</h5>
                    <p>Polished designs for corporate and office roles.</p>
                    <a href="https://www.canva.com/resumes/templates/professional/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-btn">Explore Templates</a>
                </div>
            </div>

            <!-- Modern Resume -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="resume-card">
                    <a href="https://www.canva.com/resumes/templates/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-preview">
                        <img src="{{ asset('images/modern.png') }}"
                             alt="Modern Resume Template">
                        <span class="resume-overlay">
                            Explore Templates <i class="fa fa-arrow-right"></i>
                        </span>
                    </a>
                    <h5>Modern</h5>
                    <p>Contemporary layouts with a fresh visual style.</p>
                    <a href="https://www.canva.com/resumes/templates/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-btn">Explore Templates</a>
                </div>
            </div>

            <!-- Creative Resume -->
            <div class="col-lg-3 col-md-6 col-6">
                <div class="resume-card">
                    <a href="https://www.canva.com/resumes/templates/creative/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-preview">
                        <img src="{{ asset('images/creative.png') }}"
                             alt="Creative Resume Template">
                        <span class="resume-overlay">
                            Explore Templates <i class="fa fa-arrow-right"></i>
                        </span>
                    </a>
                    <h5>Creative</h5>
                    <p>Expressive designs for creative career profiles.</p>
                    <a href="https://www.canva.com/resumes/templates/creative/"
                       target="_blank" rel="noopener noreferrer"
                       class="resume-btn">Explore Templates</a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Why Choose ApnaJobHai Section -->
<section class="why-choose-section" id="why-choose">
    <div class="container">

        <div class="why-choose-heading">
            <h2>Why Choose ApnaJobHai?</h2>
            <p>Everything you need to find opportunities and grow your career.</p>
        </div>

        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <img src="{{ asset('images/job.jpg') }}"
                        alt="Easy Job Search"
                        class="why-choose-image">
                    </div>
                    <h4>Easy Job Search</h4>
                    <p>Find suitable job opportunities based on your skills, interests and career goals.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                       <img src="{{ asset('images/explore.jpg') }}"
                        alt="Explore Companies"
                         class="why-choose-image">
                    </div>
                    <h4>Explore Companies</h4>
                    <p>Discover companies and explore career opportunities across different industries.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <img src="{{ asset('images/career.jpg') }}"
                        alt="Career Development"
                         class="why-choose-image">
                    </div>
                    <h4>Career Development</h4>
                    <p>Improve your skills with learning resources and career guidance.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <img src="{{ asset('images/every.jpg') }}"
                        alt="For Every Career "
                         class="why-choose-image">
                    </div>
                    <h4>For Every Career</h4>
                    <p>Explore opportunities and resources to support your next career move.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Testimonials Section -->
<section class="testimonials-section" id="testimonials">
    <div class="container">

        <div class="testimonials-heading">
            <h2>What Our Users Say</h2>
            <p>Hear from people who are building their careers with ApnaJobHai.</p>
        </div>

        <div class="row g-4">

            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        ★★★★★
                    </div>

                    <p class="testimonial-text">
                        ApnaJobHai made my job search easier.
                        The platform helped me explore different
                        career opportunities in one place.
                    </p>

                    <div class="testimonial-user">
                        <img src="{{ asset('images/bacche4.jpg') }}"
                    alt="Anjali Sharma"
                    class="testimonial-avatar">
                        <div>
                            <h5>Anjali Sharma</h5>
                            <span>Job Seeker</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">

                    <div class="testimonial-stars">
                        ★★★★★
                    </div>

                    <p class="testimonial-text">
                        The career resources and learning options
                        helped me understand which skills I should
                        focus on for my professional growth.
                    </p>

                    <div class="testimonial-user">
                        <img src="{{ asset('images/bacche5.jpg') }}"
                    alt="Priya Verma"
                    class="testimonial-avatar">
                        <div>
                            <h5>Priya Verma</h5>
                            <span>Aspiring Developer</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">

                    <div class="testimonial-stars">
                        ★★★★★
                    </div>

                    <p class="testimonial-text">
                        I like having job opportunities, career
                        guidance and skill development resources
                        together on one platform.
                    </p>

                    <div class="testimonial-user">
                        <img src="{{ asset('images/bacche7.jpg') }}"
                    alt="Aman Gupta"
                    class="testimonial-avatar">
                        <div>
                            <h5>Aman Gupta</h5>
                            <span>Career Explorer</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <a href="/" class="footer-logo">
                    <img src="{{ asset('images/companies/apnajobhai.webp') }}"
                    alt="ApnaJobHai"
                    class="site-logo">
</a>
                <p class="footer-about">
                    Find the right job and take the next step in your career.
                    Explore job opportunities, career resources and resume templates
                    all in one place.
                </p>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#categories">Job Roles</a></li>
                    <li><a href="#course">Our Courses</a></li>
                    <li><a href="#resume-templates">Resume Templates</a></li>
                    <li><a href="#companies">Companies</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h5>For Job Seekers</h5>
                <ul class="footer-links">
                    <li><a href="#categories">Explore Jobs</a></li>
                    <li><a href="#cities">Jobs by City</a></li>
                    <li><a href="#resume-templates">Build Your Resume</a></li>
                    <li><a href="#career-toolkit">Career Resources</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5>Contact Us</h5>
                <p class="footer-contact">
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:info@apnajobhai.com">Email Us</a>
                </p>
                <p class="footer-contact">
                    <i class="fa fa-globe"></i>
                    <a href="https://apnajobhai.com/" target="_blank" rel="noopener noreferrer">Our Website</a>
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Apna Job Hai. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let companySlideIndex = 0;

    function slideCompanies(direction) {
        const viewport = document.getElementById('companiesViewport');
        if (!viewport) return;

        const track = viewport.querySelector('.companies-track');
        if (!track) return;

        const cards = track.querySelectorAll('.company-slide-card');
        if (!cards.length) return;

        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        const cardWidth = cards[0].getBoundingClientRect().width;
        const step = cardWidth + gap;

        const visibleCards = Math.max(
            1,
            Math.round((viewport.clientWidth + gap) / step)
        );

        const maxIndex = Math.max(0, cards.length - visibleCards);

        companySlideIndex += direction;

        if (companySlideIndex < 0) {
            companySlideIndex = maxIndex;
        } else if (companySlideIndex > maxIndex) {
            companySlideIndex = 0;
        }

        track.style.transform =
            `translateX(-${companySlideIndex * step}px)`;
    }

    window.addEventListener('resize', function () {
        companySlideIndex = 0;

        const track = document.querySelector('.companies-track');
        if (track) {
            track.style.transform = 'translateX(0)';
        }
    });
</script>

<!-- Floating Chatbot -->
<div id="chatbot-box" style="display: none;">
    <div class="chatbot-header">
        <span><i class="fa fa-comments"></i> ApnaJobHai Career Assistant</span>
        <button type="button" onclick="toggleChat()">×</button>
    </div>

    <div class="chatbot-body">
       <p class="bot-message">
    Hi! 👋 Welcome to ApnaJobHai.
    Your career journey starts here!
    May I know your name?
</p>
    </div>

    <div class="chatbot-input">
        <input type="text" id="chat-message" placeholder="Type your message...">
        <button type="button" onclick="sendMessage()">
            <i class="fa fa-paper-plane"></i>
        </button>
    </div>
</div>

<button id="chatbot-toggle" type="button" onclick="toggleChat()">
    <i class="fa fa-comments"></i>
</button>

<script>
function toggleChat() {
    var chat = document.getElementById('chatbot-box');

    if (chat.style.display === 'none') {
        chat.style.display = 'block';
    } else {
        chat.style.display = 'none';
    }
}
</script>

<script>
async function sendMessage() {
    var input = document.getElementById('chat-message');
    var message = input.value.trim();

    if (message === '') {
        return;
    }

    var body = document.querySelector('.chatbot-body');
    var button = document.querySelector('.chatbot-input button');

    // Show user's message
    var userMsg = document.createElement('p');
    userMsg.textContent = message;
    userMsg.style.cssText =
        'background:#fff0df;padding:10px;border-radius:10px;' +
        'font-size:13px;margin:10px 0;text-align:right;';

    body.appendChild(userMsg);

    input.value = '';
    input.disabled = true;
    button.disabled = true;
   requestAnimationFrame(function () {
    body.scrollTop = body.scrollHeight;
});

    try {
        var response = await fetch("{{ route('chatbot.message') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },
            body: JSON.stringify({
                message: message
            })
        });

        var data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.message || 'Unable to send message.'
            );
        }

        // Show chatbot's reply
        var botMsg = document.createElement('p');
        botMsg.textContent = data.reply;
        botMsg.className = 'bot-message';

        body.appendChild(botMsg);

    } catch (error) {
        var errorMsg = document.createElement('p');
        errorMsg.className = 'bot-message';
        errorMsg.textContent =
            'Sorry, something went wrong. Please try again.';

        body.appendChild(errorMsg);

        console.error(error);

    } finally {
        input.disabled = false;
        button.disabled = false;
        input.focus();
        body.scrollTop = body.scrollHeight;
    }
}

// Allow sending the message with Enter
document.getElementById('chat-message').addEventListener(
    'keydown',
    function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            sendMessage();
        }
    }
);
</script>

</body>
</html>
