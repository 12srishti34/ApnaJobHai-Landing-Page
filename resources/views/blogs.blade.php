<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blogs | ApnaJobHai</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg blog-navbar">
        <div class="container">

            <a class="brand-name" href="{{ url('/') }}">
                <img src="{{ asset('images/companies/apnajobhai.webp') }}"
                alt="ApnaJobHai"
                class="site-logo">
                 <span class="blog-brand-name">
       
    </span>
</a>
            

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#blogNavbar"
                    aria-controls="blogNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="blogNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#jobs">Find Jobs</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#categories">Categories</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#companies">Companies</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#courses">Our Courses</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('blogs') }}">Blogs</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>


    <!-- Blog Hero -->
    <section class="blog-hero">
        <div class="container">
            <span class="hero-label">APNAJOBHAI CAREER HUB</span>

            <h1>Explore Our Latest <span>Blog Articles</span></h1>

            <p>
                Discover practical career advice, job search tips, resume
                guidance and interview strategies to help you take the next
                step in your professional journey.
            </p>
        </div>
    </section>


    <!-- Blog Listing -->
    <section class="blog-section">
        <div class="container">

            <h2 class="section-heading">Latest Blogs & Career Insights</h2>

            <p class="section-description">
                Helpful ideas and resources to support your career journey.
            </p>


    <!-- Blog 1 -->
             <div class="row g-4 align-items-start">

    <!-- Left Side: Existing Blog Cards -->
    <div class="col-lg-8">

            <article class="blog-card"  
    onclick="window.location.href='{{ route('blog.detail', 'resume-that-gets-noticed') }}'"
    style="cursor: pointer;">
                <img
                    src="https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=700&q=80"
                    alt="Resume and career planning"
                    class="blog-image">

                <div class="blog-content">
                    <span class="blog-category">Resume Tips</span>

                    <h3>How to Create a Resume That Gets Noticed</h3>

                    <p>
                        Learn how freshers can build a professional resume,
                        highlight their strengths and present their skills
                        clearly to potential employers.
                    </p>

                    <div class="blog-meta">
                        <span><i class="fa fa-calendar"></i> 20 Oct 2026</span>
                        <span><i class="fa fa-clock-o"></i> 5 min read</span>
                    </div>

                    <a href="{{ route('blog.detail', 'resume-that-gets-noticed') }}" class="read-more">
                        Read More <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <!-- Blog 2 -->
            <article class="blog-card"
    onclick="window.location.href='{{ route('blog.detail', 'interview-questions-for-freshers') }}'"
    style="cursor: pointer;">
                <img
                    src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=700&q=80"
                    alt="Job interview preparation"
                    class="blog-image">

                <div class="blog-content">
                    <span class="blog-category">Interview Preparation</span>

                    <h3>Top Interview Questions Every Fresher Should Prepare For</h3>

                    <p>
                        Get familiar with common interview questions,
                        learn how to explain your strengths and prepare
                        to present yourself confidently.
                    </p>

                    <div class="blog-meta">
                        <span><i class="fa fa-calendar"></i> 18 Oct 2026</span>
                        <span><i class="fa fa-clock-o"></i> 7 min read</span>
                    </div>

                    <a href="{{ route('blog.detail', 'interview-questions-for-freshers') }}"class="read-more">
                    Read More <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <!-- Blog 3 -->
            <article class="blog-card"
    onclick="window.location.href='{{ route('blog.detail', 'first-job-after-graduation') }}'"
    style="cursor: pointer;">
                <img
                    src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=700&q=80"
                    alt="Searching for jobs online"
                    class="blog-image">

                <div class="blog-content">
                    <span class="blog-category">Job Search</span>

                    <h3>How to Find Your First Job After Graduation</h3>

                    <p>
                        Explore practical ways to search for fresher
                        opportunities, improve applications and organise
                        your job search more effectively.
                    </p>

                    <div class="blog-meta">
                        <span><i class="fa fa-calendar"></i> 15 Oct 2026</span>
                        <span><i class="fa fa-clock-o"></i> 6 min read</span>
                    </div>

                    <a href="{{ route('blog.detail', 'first-job-after-graduation') }}"class="read-more">
                        Read More <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <!-- Blog 4 -->
            <article class="blog-card"
            onclick="window.location.href='{{ route('blog.detail', 'in-demand-career-skills') }}'"
    style="cursor: pointer;">
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80"
                    alt="Learning new professional skills"
                    class="blog-image">

                <div class="blog-content">
                    <span class="blog-category">Career & Skills</span>

                    <h3>In-Demand Skills to Learn for Better Career Opportunities</h3>

                    <p>
                        Understand how technical knowledge, communication
                        and problem-solving skills can help you prepare
                        for different career paths.
                    </p>

                    <div class="blog-meta">
                        <span><i class="fa fa-calendar"></i> 12 Oct 2026</span>
                        <span><i class="fa fa-clock-o"></i> 8 min read</span>
                    </div>

                    <a href="{{ route('blog.detail', 'in-demand-career-skills') }}"class="read-more">
                        Read More <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </article>


            <!-- Blog 5 -->
            <article class="blog-card"
                 onclick="window.location.href='{{ route('blog.detail', 'linkedin-profile-for-freshers') }}'"
    style="cursor: pointer;">
                <img
                    src="https://images.unsplash.com/photo-1611944212129-29977ae1398c?auto=format&fit=crop&w=700&q=80"
                    alt="Professional networking and career profile"
                    class="blog-image">

                <div class="blog-content">
                    <span class="blog-category">Career Growth</span>

                    <h3>How to Build a Professional LinkedIn Profile as a Fresher</h3>

                    <p>
                        Discover ways to present your education, projects,
                        skills and achievements to create a stronger
                        professional online presence.
                    </p>

                    <div class="blog-meta">
                        <span><i class="fa fa-calendar"></i> 10 Oct 2026</span>
                        <span><i class="fa fa-clock-o"></i> 5 min read</span>
                    </div>

                    <a href="{{ route('blog.detail', 'linkedin-profile-for-freshers') }}"class="read-more">
                        Read More <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </article>


                        <!-- Career CTA -->
            <div class="blog-cta">
                <h3>Your Next Career Move Starts Here</h3>

                <p>
                    Explore job opportunities and take the next step
                    towards your professional goals.
                </p>

                <a href="{{ url('/') }}#jobs" class="cta-link">
                    Explore Jobs <i class="fa fa-arrow-right"></i>
                </a>
            </div>

        </div>
        <!-- Left Blog Cards Column Ends -->

        <!-- Right Sidebar -->
        <aside class="col-lg-4 blog-sticky-sidebar">

           

<!-- Subscribe Card -->
<div class="blog-sidebar-card subscribe-card">

    <div class="subscribe-icon">
        <i class="fa fa-envelope-o"></i>
    </div>

    <h3>Stay Updated!</h3>

    <p>
        Get the latest career tips, job-search advice
        and useful resources delivered to your inbox.
    </p>

    <form action="{{ route('subscribe.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Enter your name"
                value="{{ old('name') }}"
                required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email address"
                value="{{ old('email') }}"
                required>

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="subscribe-btn">
            Subscribe Now
            <i class="fa fa-arrow-right"></i>
        </button>
    </form>

    @if (session('success'))
        <p class="text-success mt-2">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="text-danger mt-2">{{ session('error') }}</p>
    @endif

    <small>
        <i class="fa fa-lock"></i>
        Your information stays private.
    </small>

</div>
<!-- Subscribe Card Ends -->


<!-- Latest Posts Sidebar -->
<div class="blog-sidebar-card latest-posts-card">
    <h4>Career Quick Reads</h4>

    <a href="https://unsplash.com/photos/business-situation-job-interview-concept-business-find-job-HqP8kRvmrkQ"
       target="_blank" rel="noopener noreferrer"
       class="latest-post-item">
       <img src="https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=400&q=80"
     alt="Resume writing">
        <div>
            <h5>Build a Strong Resume</h5>
            <p>Tips to make your CV clear and professional.</p>
        </div>
    </a>

    <a href="https://www.linkedin.com/"
       target="_blank" rel="noopener noreferrer"
       class="latest-post-item">
        <img src="https://media.licdn.com/dms/image/v2/D4E22AQEIyQbQO09U0A/feedshare-shrink_800/B4EZccMfNIHYAg-/0/1748524726175?e=2147483647&t=QQJM3VZjeyelOWoCf-nJE3P1RP0IIX6sAoFP0I8R1FI&v=beta"
             alt="Job interview preparation" />
        <div>
            <h5>Prepare for Interviews</h5>
            <p>Build confidence for your next interview.</p>
        </div>
    </a>

    <a href="https://talentmagazin.de/outplacement-und-weiterbildung-ein-integrativer-ansatz-fuer-karrierewechsel/"
       target="_blank" rel="noopener noreferrer"
       class="latest-post-item">
        <img src="https://talentmagazin.de/uploads/images/outplacement-und-weiterbildung-ein-integrativer-ansatz-fuer-karrierewechsel-1773611789.webp"
             alt="Career development" />
        <div>
            <h5>Grow Your Career Skills</h5>
            <p>Keep learning and strengthen your skills.</p>
        </div>
    </a>

    <a href="https://www.caparo.co.in/people/graduates-and-management-trainees"
       target="_blank" rel="noopener noreferrer"
       class="latest-post-item">
        <img src="https://www.caparo.co.in/images/graduate-pic.jpg"
             alt="Starting a career" />
        <div>
            <h5>Start Your Career Journey</h5>
            <p>Explore ways to begin your professional journey.</p>
        </div>
    </a>
</div>
<!-- Latest Posts Sidebar Ends -->


</aside>
    <!-- Right Sidebar Ends -->

</div>
<!-- Blog Listing Row Ends -->

        </div>
    </section>


    <!-- Footer -->
    <footer class="blog-footer">
        <div class="container">

            <div class="row g-4">

                <div class="col-lg-5 col-md-6">
                    <div class="footer-brand">
                        <img src="{{ asset('images/companies/apnajobhai.webp') }}"
                alt="ApnaJobHai"
                class="site-logo">
                            
                    </div>

                    <p class="footer-text">
                        ApnaJobHai helps job seekers explore career
                        opportunities, discover useful resources and
                        take confident steps towards their future.
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Quick Links</h5>

                    <div class="footer-links">
                        <a href="{{ url('/') }}">Home</a>
                        <a href="{{ url('/') }}#jobs">Find Jobs</a>
                        <a href="{{ url('/') }}#companies">Companies</a>
                        <a href="{{ route('blogs') }}">Blogs</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5>Career Resources</h5>

                    <div class="footer-links">
                        <a href="{{ url('/') }}#courses">Our Courses</a>
                        <a href="{{ url('/') }}#career-toolkit">Career Tools</a>
                        <a href="{{ url('/') }}#career-inquiry">Career Guidance</a>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} ApnaJobHai. All rights reserved.
            </div>

        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

