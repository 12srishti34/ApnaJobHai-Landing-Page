<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CareerInquiryController;
use App\Http\Controllers\ChatbotController;

Route::post('/chatbot/message',[ChatbotController::class,'sendMessage'])
->name('chatbot.message');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chatbot/reset', function () {
    session()->forget('chatbot_conversation_id');

    return redirect('/');
});

Route::post('/career-inquiry', [CareerInquiryController::class, 'store'])
    ->name('career-inquiry.store');

Route::get('/blog', function() {
    return view('blogs');
})->name('blogs');

Route::post('/subscribe', [
    App\Http\Controllers\SubscriptionController::class,
    'store'
])->name('subscribe.store');


Route::get('/blog/{slug}', function ($slug) {
    $blogs = [
        'resume-that-gets-noticed' => [
            'title' => 'How to Create a Resume That Gets Noticed',
            'category' => 'Resume Tips',
            'date' => '20 Oct 2026',
            'read_time' => '5 min read',
            'image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
        ],
        'interview-questions-for-freshers' => [
            'title' => 'Top Interview Questions Every Fresher Should Prepare For',
            'category' => 'Interview Preparation',
            'date' => '18 Oct 2026',
            'read_time' => '7 min read',
            'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
        ],
        'first-job-after-graduation' => [
            'title' => 'How to Find Your First Job After Graduation',
            'category' => 'Job Search',
            'date' => '15 Oct 2026',
            'read_time' => '6 min read',
            'image' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1200&q=80',
        ],
        'in-demand-career-skills' => [
            'title' => 'In-Demand Skills to Learn for Better Career Opportunities',
            'category' => 'Career & Skills',
            'date' => '12 Oct 2026',
            'read_time' => '8 min read',
            'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
        ],
        'linkedin-profile-for-freshers' => [
            'title' => 'How to Build a Professional LinkedIn Profile as a Fresher',
            'category' => 'Career Growth',
            'date' => '10 Oct 2026',
            'read_time' => '5 min read',
            'image' => 'https://images.unsplash.com/photo-1611944212129-29977ae1398c?auto=format&fit=crop&w=1200&q=80',
        ],
    ];

    abort_unless(isset($blogs[$slug]), 404);

    return view('blog-detail', [
        'blog' => $blogs[$slug],
        'slug' => $slug,
    ]);
})->name('blog.detail');

 
// SEO Practical: 301 Permanent Redirect
Route::get('/seo-test/old-page', function () {
    return redirect('/seo-test/new-page', 301);
});

Route::get('/seo-test/new-page', function () {
    return response('301 redirect successful!');
});

// SEO Practical: 302 Temporary Redirect
Route::get('/seo-test/temporary-page', function () {
    return redirect('/seo-test/temporary-destination', 302);
});

Route::get('/seo-test/temporary-destination', function () {
    return response('302 redirect successful!');
});



// Technical SEO testing: 301 permanent redirect
Route::get('/seo-test/old-page', function () {
    return redirect('/seo-test/new-page', 301);
});

Route::get('/seo-test/new-page', function () {
    return response('301 redirect destination reached.');
});

// Technical SEO testing: 302 temporary redirect
Route::get('/seo-test/temporary-page', function () {
    return redirect('/seo-test/temporary-destination', 302);
});

Route::get('/seo-test/temporary-destination', function () {
    return response('302 redirect destination reached.');
});


