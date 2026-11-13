
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $blog['title'] }} | ApnaJobHai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .article-page { background: #f7f9fc; padding: 55px 0 75px; }
        .article-container { max-width: 900px; margin: auto; background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.06); }
        .article-back { display: inline-block; color: #f58220; text-decoration: none; font-weight: 600; margin-bottom: 25px; }
        .article-category { display: inline-block; background: #fff0e3; color: #e66f0b; padding: 7px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; }
        .article-title { font-size: clamp(28px, 4vw, 42px); line-height: 1.25; font-weight: 800; color: #172033; margin: 18px 0; }
        .article-meta { color: #737b8c; font-size: 14px; margin-bottom: 25px; }
        .article-hero-image { width: 100%; height: 390px; object-fit: cover; border-radius: 12px; margin-bottom: 30px; }
        .article-body { color: #424b5c; font-size: 16px; line-height: 1.9; }
        .article-body h2 { color: #172033; font-size: 25px; font-weight: 750; margin-top: 30px; margin-bottom: 12px; }
        .article-body ul { padding-left: 24px; }
        .article-body li { margin-bottom: 8px; }
        .article-bottom { margin-top: 35px; padding: 25px; background: #fff5eb; border-radius: 12px; }
        .article-bottom a { color: #e66f0b; font-weight: 700; text-decoration: none; }
        @media (max-width: 576px) {
            .article-container { padding: 22px; }
            .article-hero-image { height: 230px; }
        }
    </style>
</head>
<body>

<nav class="navbar blog-navbar">
    <div class="container">
        <a class="brand-name" href="{{ url('/') }}">
            <img src="{{ asset('images/companies/apnajobhai.webp') }}" alt="ApnaJobHai" class="site-logo">
        </a>
        <a href="{{ route('blogs') }}" class="article-back mb-0">
            <i class="fa fa-arrow-left"></i> All Blogs
        </a>
    </div>
</nav>

<section class="article-page">
    <div class="container">
        <article class="article-container">

            <a href="{{ route('blogs') }}" class="article-back">
                <i class="fa fa-arrow-left"></i> Back to Blogs
            </a>

            <div>
                <span class="article-category">{{ $blog['category'] }}</span>
            </div>

            <h1 class="article-title">{{ $blog['title'] }}</h1>

            <div class="article-meta">
                <i class="fa fa-calendar"></i> {{ $blog['date'] }}
                &nbsp;&nbsp; <i class="fa fa-clock-o"></i> {{ $blog['read_time'] }}
                &nbsp;&nbsp; <i class="fa fa-user"></i> ApnaJobHai Team
            </div>

            <img src="{{ $blog['image'] }}" alt="{{ $blog['title'] }}" class="article-hero-image">

            <div class="article-body">

                @if($slug === 'resume-that-gets-noticed')
                    <p>A resume is often the first impression you make on a recruiter. For freshers, a clear and well-organised resume can help communicate education, skills, projects and potential—even without years of work experience.</p>

                    <h2>1. Keep Your Resume Simple and Professional</h2>
                    <p>Choose a clean layout, readable font and consistent spacing. Keep the information relevant to the role you are applying for. Avoid unnecessary graphics and long paragraphs.</p>

                    <h2>2. Add the Important Sections</h2>
                    <ul>
                        <li>Contact details and a professional email address.</li>
                        <li>A short career objective tailored to the role.</li>
                        <li>Education, certifications and relevant coursework.</li>
                        <li>Technical skills and soft skills you can demonstrate.</li>
                        <li>Academic projects, internships and practical experience.</li>
                    </ul>

                    <h2>3. Highlight Projects and Achievements</h2>
                    <p>If you are a fresher, projects can show how you apply what you have learned. Explain what you built, which tools you used and what your contribution was. Include links to a portfolio or GitHub profile when relevant.</p>

                    <h2>4. Tailor It to Each Job</h2>
                    <p>Read the job description and highlight the skills and experience that genuinely match it. Use clear wording and relevant keywords, but never claim skills or experience you do not have.</p>

                    <h2>5. Proofread Before Applying</h2>
                    <p>Check spelling, grammar, dates, links and contact details. Save the final resume as a PDF unless the employer requests another format.</p>

                    <h2>Final Thoughts</h2>
                    <p>A strong fresher resume does not need to be lengthy. Focus on clarity, relevant skills and evidence of your learning. Update it as you complete new projects and gain experience.</p>

                @elseif($slug === 'interview-questions-for-freshers')
                    <p>Your first interview can feel challenging, but preparation makes it easier to explain your skills and interests. Employers may ask about your education, projects, strengths and reasons for applying.</p>

                    <h2>1. Tell Me About Yourself</h2>
                    <p>Prepare a short introduction covering your education, relevant skills, projects and the kind of role you want. Keep it focused on your professional background.</p>

                    <h2>2. What Are Your Strengths?</h2>
                    <p>Choose two or three genuine strengths, such as problem-solving, teamwork or willingness to learn. Give a brief example that demonstrates each strength.</p>

                    <h2>3. What Is One Area You Want to Improve?</h2>
                    <p>Be honest about a skill you are developing and explain the steps you are taking to improve it. Show that you can accept feedback and learn.</p>

                    <h2>4. Explain a Project You Have Worked On</h2>
                    <p>Describe the project's purpose, the technologies used, your contribution and one challenge you solved. Practise explaining technical decisions in simple language.</p>

                    <h2>5. Why Do You Want This Job?</h2>
                    <p>Connect the responsibilities of the role with your interests and current skills. Research the company beforehand so your answer is specific and genuine.</p>

                    <h2>Interview Preparation Checklist</h2>
                    <ul>
                        <li>Read the job description carefully.</li>
                        <li>Research the company and its work.</li>
                        <li>Practise answers aloud without memorising every word.</li>
                        <li>Keep your resume and project details ready.</li>
                        <li>Prepare a few thoughtful questions for the interviewer.</li>
                    </ul>

                    <h2>Final Thoughts</h2>
                    <p>You do not need to know everything as a fresher. Communicate honestly, explain your thought process and show that you are ready to learn.</p>

                @elseif($slug === 'first-job-after-graduation')
                    <p>Finding your first job after graduation takes planning, consistency and patience. A focused search can help you spend more time applying to suitable opportunities instead of sending the same application everywhere.</p>

                    <h2>1. Decide Which Roles to Target</h2>
                    <p>Identify entry-level roles that match your education, interests and skills. Make a shortlist of job titles and the basic requirements employers commonly mention.</p>

                    <h2>2. Prepare Your Resume and Profiles</h2>
                    <p>Update your resume, professional networking profile and portfolio if you have one. Make sure your projects, skills and contact details are accurate and consistent.</p>

                    <h2>3. Use Multiple Job Search Methods</h2>
                    <ul>
                        <li>Check reputable job portals and company career pages.</li>
                        <li>Connect with college placement teams and alumni.</li>
                        <li>Attend relevant career fairs and professional events.</li>
                        <li>Ask your network about genuine entry-level openings.</li>
                    </ul>

                    <h2>4. Customise Each Application</h2>
                    <p>Read the role requirements before applying. Highlight relevant skills and projects, and follow the application instructions carefully.</p>

                    <h2>5. Track Your Applications</h2>
                    <p>Maintain a simple record of company names, role titles, application dates and follow-up dates. This helps you stay organised and prepare when recruiters respond.</p>

                    <h2>6. Watch Out for Job Scams</h2>
                    <p>Be cautious if someone demands money for a guaranteed job or asks for sensitive financial information. Verify the employer and the opening through official channels.</p>

                    <h2>Final Thoughts</h2>
                    <p>Keep learning while you apply. A routine that combines suitable applications, interview practice and skill development can help you improve over time.</p>

                @elseif($slug === 'in-demand-career-skills')
                    <p>Career requirements change as workplaces adopt new tools and processes. Building a mix of practical technical abilities and professional skills can help freshers prepare for a wider range of opportunities.</p>

                    <h2>1. Digital and Technical Skills</h2>
                    <p>Depending on your target role, learn relevant tools such as spreadsheets, programming languages, databases, design software or analytics platforms. Start with the skills that appear most often in job descriptions for your chosen field.</p>

                    <h2>2. Communication</h2>
                    <p>Clear writing, active listening and explaining ideas simply are useful across many roles. Practise writing professional emails and describing your work to someone who is not familiar with it.</p>

                    <h2>3. Problem-Solving</h2>
                    <p>Break a difficult task into smaller steps, identify what you know and test possible solutions. Explain your reasoning rather than focusing only on the final answer.</p>

                    <h2>4. Teamwork and Adaptability</h2>
                    <p>Projects often involve sharing updates, accepting feedback and working with people who have different approaches. Be prepared to describe how you contributed to a group task or handled a change.</p>

                    <h2>5. Build Practical Projects</h2>
                    <p>Use what you learn to create small, complete projects. Document the purpose, tools and outcomes so employers can understand your contribution.</p>

                    <h2>How to Choose What to Learn</h2>
                    <ul>
                        <li>Pick a target role or career path first.</li>
                        <li>Review several relevant job descriptions.</li>
                        <li>Identify the skills that recur across those descriptions.</li>
                        <li>Practise one skill at a time and build something practical.</li>
                    </ul>

                    <h2>Final Thoughts</h2>
                    <p>You do not need to learn every new tool at once. Focus on relevant fundamentals, practise consistently and show what you can do through real examples.</p>

                @elseif($slug === 'linkedin-profile-for-freshers')
                    <p>A professional LinkedIn profile can help recruiters and other professionals understand your background. Even without extensive work experience, you can present your education, projects, interests and developing skills clearly.</p>

                    <h2>1. Choose a Clear Profile Photo</h2>
                    <p>Use a recent, professional-looking photo where your face is easy to see. Choose a simple background and a photo that feels appropriate for your target industry.</p>

                    <h2>2. Write a Useful Headline</h2>
                    <p>Include your current role or education, your area of interest and relevant skills. Avoid vague headlines that do not tell people what you are learning or pursuing.</p>

                    <h2>3. Complete the About Section</h2>
                    <p>Write a short introduction covering your background, interests, skills and goals. Keep it natural and specific rather than filling it with generic claims.</p>

                    <h2>4. Showcase Projects and Skills</h2>
                    <p>Add relevant academic projects, internships, certifications and practical work. Explain your contribution and include a portfolio link where appropriate.</p>

                    <h2>5. Add Education and Experience Accurately</h2>
                    <p>Keep dates, qualifications and job titles accurate. Describe internship responsibilities honestly and update your profile as you gain experience.</p>

                    <h2>6. Build Your Professional Network</h2>
                    <p>Connect thoughtfully with classmates, alumni, recruiters and people working in your field. Personalise connection messages and engage with useful industry content.</p>

                    <h2>Final Thoughts</h2>
                    <p>Your LinkedIn profile is an evolving professional introduction. Keep it accurate, highlight your strongest evidence and update it as you complete new work.</p>
                @endif

            </div>

            <div class="article-bottom">
                <h3>Ready for your next career move?</h3>
                <p>Explore opportunities and useful career resources on ApnaJobHai.</p>
                <a href="{{ url('/') }}#jobs">Explore Jobs <i class="fa fa-arrow-right"></i></a>
                &nbsp;&nbsp; | &nbsp;&nbsp;
                <a href="{{ route('blogs') }}">Read More Blogs</a>
            </div>

        </article>
    </div>
</section>

<footer class="blog-footer">
    <div class="container text-center">
        <p class="mb-0">&copy; {{ date('Y') }} ApnaJobHai. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
