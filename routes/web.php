<?php

use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UniversityApplicationFormController;
use App\Http\Controllers\ProgramsController;
use App\Http\Controllers\CorporateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudyAbroadApplicationController;
use App\Http\Controllers\StudyAbroadVisaController;
use App\Http\Controllers\StudyAbroadGlobalScholarshipController;
use Illuminate\Support\Str;
use App\Http\Controllers\CollegeNewsController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\StudyIndiaAuthController;
use App\Http\Controllers\StudyIndiaReviewController;
use App\Http\Controllers\StudyAbroadReviewController;
use App\Http\Controllers\StudyIndiaController;
use App\Http\Controllers\SuccessStoryController;
use App\Http\Controllers\EntranceExamController;
use App\Http\Controllers\CommonUniversityController;
use App\Http\Controllers\IndiaScholarshipController;
use App\Http\Controllers\UniversityRecognitionController;
use App\Http\Controllers\IgnitionCourseController;
use App\Http\Controllers\CommonCourseController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/our-process', [HomeController::class, 'our_process'])->name('our-process');
Route::get('/online-learning-overview', [HomeController::class, 'online_learning_overview'])->name('online-learning-overview');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Universities
Route::get('/universities/nmims-distance-education-online-degree-programs', [HomeController::class, 'nmims_distance_education_online_degree_programs'])->name('nmims-distance-education-online-degree-programs');
Route::get('/universities/vit-online-degree-courses', [HomeController::class, 'vit_online_degree_courses'])->name('vit-online-degree-courses');
Route::get('/universities/vellore-institute-of-technology', [HomeController::class, 'vellore_institute_of_technology'])->name('vellore-institute-of-technology');
Route::get('/universities/amity-university-online-ug-pg-courses', [HomeController::class, 'amity_university_online_ug_pg_courses'])->name('amity-university-online-ug-pg-courses');
Route::get('/universities/manipal-online', [HomeController::class, 'manipal_online'])->name('manipal-online');
Route::get('/universities/smu', [HomeController::class, 'smu'])->name('smu');
Route::get('/universities/dr-d-y-patil-pune', [HomeController::class, 'dr_d_y_patil_pune'])->name('dr-d-y-patil-pune');
Route::get('/universities/jain-online', [HomeController::class, 'jain_online'])->name('jain-online');
Route::get('/universities/nldalmia-online', [HomeController::class, 'nldalmia_online'])->name('nldalmia-online');
Route::get('/universities/vivekananda-global-university-online', [HomeController::class, 'vivekananda_global_university_online'])->name('vivekananda-global-university-online');
Route::get('/universities/gla-university-online', [HomeController::class, 'gla_university_online'])->name('gla-university-online');
Route::get('/universities/university-of-massachusetts-global-online', [HomeController::class, 'university_of_massachusetts_global_online'])->name('university-of-massachusetts-global-online');
Route::get('/universities/bennett-university', [HomeController::class, 'bennett_university'])->name('bennett-university');
// Route::get('/courses', [HomeController::class, 'courses'])->name('courses');

Route::get('/bloglist', [HomeController::class, 'bloglist'])->name('bloglist');
Route::get('/bloglist/nmims-distance-education-admission-2026-process-fees', [HomeController::class, 'nmims_distance_education_admission_2026_process_fees'])->name('nmims-distance-education-admission-2026-process-fees');
Route::get('/bloglist/best-online-mba-india-universities', [HomeController::class, 'best_online_mba_india_universities'])->name('best-online-mba-india-universities');
Route::get('/bloglist/blog-career-options-after-10-12', [HomeController::class, 'blog_career_options_after_10_12'])->name('blog-career-options-after-10-12');
Route::get('/bloglist/blog-school-admissions-board-selection-guide', [HomeController::class, 'blog_school_admissions_board_selection_guide'])->name('blog-school-admissions-board-selection-guide');
Route::get('/bloglist/blog-ultimate-study-abroad-guide', [HomeController::class, 'blog_ultimate_study_abroad_guide'])->name('blog-ultimate-study-abroad-guide');

Route::get('/university-application-form', [HomeController::class, 'university_application_form'])->name('university-application-form');
Route::get('/privacy-policy', [HomeController::class, 'privacy_policy'])->name('privacy-policy');

Route::get('/courses/amity-online-ba-admission', [HomeController::class, 'amity_online_ba_admission'])->name('amity-online-ba-admission');
Route::get('/courses/amity-online-bba-admission', [HomeController::class, 'amity_online_bba_admission'])->name('amity-online-bba-admission');
Route::get('/courses/amity-online-mba-admission', [HomeController::class, 'amity_online_mba_admission'])->name('amity-online-mba-admission');
Route::get('/courses/vit-online-mba-admission', [HomeController::class, 'vit_online_mba_admission'])->name('vit-online-mba-admission');
Route::get('/courses/nmims-online-mba-admission', [HomeController::class, 'nmims_online_mba_admission'])->name('nmims-online-mba-admission');

Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
Route::post('/university-application-form', [UniversityApplicationFormController::class, 'store'])->name('university-application-form.store');
Route::post('/contact-form', [ContactFormController::class, 'store'])->name('contact-form.store');

Route::get('/counselling/dmit-test', [HomeController::class, 'd_mit_test'])->name('dmit-test');
Route::get('/counselling/career-counselling', [HomeController::class, 'career_counseling'])->name('career-counselling');

// Route::get('/study-abroad', [HomeController::class, 'study_abroad'])->name('study-abroad');

// --- Online Education ---------------------------------------------------
Route::get('/online-undergraduate-program', [ProgramsController::class, 'undergraduate'])
    ->name('programs.undergraduate');

Route::get('/online-mba-program', [ProgramsController::class, 'mba'])
    ->name('programs.mba');

Route::get('/executive-program', [ProgramsController::class, 'executive'])
    ->name('programs.executive');

// --- Corporate ------------------------------------------------------------
Route::get('/corporate-education-partnership', [CorporateController::class, 'education'])
    ->name('corporate.education');

Route::get('/corporate-training', [CorporateController::class, 'training'])
    ->name('corporate.training');

Route::get('/corporate-recruitment-training', [CorporateController::class, 'recruitment'])
    ->name('corporate.recruitment');



// Study Abroad Exams Page Start

Route::get('/exams', [ExamController::class, 'index'])
    ->name('exams.index');

Route::get('/exams/{slug}', [ExamController::class, 'show'])
    ->name('exams.show');

// Study Abroad Exams Page End



//  Study Abroad Application Register page start 



Route::get('/study-abroad/application', [
    StudyAbroadApplicationController::class,
    'create'
])->name('study-abroad.application');

Route::post('/study-abroad/application/personal', [
    StudyAbroadApplicationController::class,
    'savePersonalDetails'
])->name('study-abroad.personal');

Route::get('/study-abroad/application/step-2', [
    StudyAbroadApplicationController::class,
    'step2'
])->name('study-abroad.step2');

Route::post('/study-abroad/application/education', [
    StudyAbroadApplicationController::class,
    'saveEducationPreferences'
])->name('study-abroad.education');


Route::get('/study-abroad/application/step-3', [
    StudyAbroadApplicationController::class,
    'step3'
])->name('study-abroad.step3');

Route::post('/study-abroad/application/past-education', [
    StudyAbroadApplicationController::class,
    'savePastEducation'
])->name('study-abroad.past-education');

Route::get('/study-abroad/application/otp', [
    StudyAbroadApplicationController::class,
    'otp'
])->name('study-abroad.otp');

Route::post('/study-abroad/application/otp/verify', [
    StudyAbroadApplicationController::class,
    'verifyOtp'
])->name('study-abroad.otp.verify');

Route::get('/study-abroad/application/completed', [
    StudyAbroadApplicationController::class,
    'completed'
])->name('study-abroad.completed');

//  Study Abroad Application Register page start 



Route::get('/counselling/psychometric_assessment', [HomeController::class, 'psychometric_assessment'])
    ->name('counselling.psychometric_assessment');

Route::get(
    '/study-abroad',
    [StudyAbroadApplicationController::class, 'create']
)->name('study-abroad.application');

Route::get(
    '/study-abroad/otp',
    [StudyAbroadApplicationController::class, 'otp']
)->name('study-abroad.otp');

Route::post(
    '/study-abroad/verify-otp',
    [StudyAbroadApplicationController::class, 'verifyOtp']
)->name('study-abroad.verify-otp');

Route::get(
    '/study-abroad/completed',
    [StudyAbroadApplicationController::class, 'completed']
)->name('study-abroad.completed');


// Route::get('/study-abroad', function () {
//     return view('study_abroad');
// })->name('study-abroad');

Route::get('/study-abroad', [StudyAbroadApplicationController::class, 'studyAbroad'])
    ->name('study-abroad');

Route::get('/world-universities', [StudyAbroadApplicationController::class, 'worldUniversities'])
    ->name('world-universities');


Route::get('study-abroad/auth', [StudyAbroadApplicationController::class, 'showAuth'])->name('study-abroad.auth');
Route::get('study-abroad/login', [StudyAbroadApplicationController::class, 'showLoginForm'])->name('study-abroad.login');
Route::post('study-abroad/login', [StudyAbroadApplicationController::class, 'sendLoginOtp'])->name('study-abroad.login.submit');
Route::get('study-abroad/login-otp', [StudyAbroadApplicationController::class, 'showLoginOtpForm'])->name('study-abroad.login.otp');
Route::post('study-abroad/login-otp', [StudyAbroadApplicationController::class, 'verifyLoginOtp'])->name('study-abroad.login.verify');
Route::post('study-abroad/otp/resend', [StudyAbroadApplicationController::class, 'resendOtp'])
    ->name('study-abroad.otp.resend');

Route::post('study-abroad/login-otp/resend', [StudyAbroadApplicationController::class, 'resendLoginOtp'])
    ->name('study-abroad.login.otp.resend');
// Register / Form Routes
Route::get('study-abroad/application', [StudyAbroadApplicationController::class, 'create'])->name('study-abroad.application');



// Visa Process Start 
Route::get(
    'study-abroad/visa-process',
    [StudyAbroadVisaController::class, 'index']
)->name('study-abroad.visa-process');

Route::get(
    'study-abroad/visa-process/{country}',
    [StudyAbroadVisaController::class, 'show']
)->name('study-abroad.visa-guide');

// Visa Process End


// Global Scholarship Section Start here 

Route::get('/study-abroad/global-scholarships', [StudyAbroadGlobalScholarshipController::class, 'index'])
    ->name('study-abroad.global-scholarships');

Route::get('/study-abroad/global-scholarships/{scholarship_id}', [StudyAbroadGlobalScholarshipController::class, 'show'])
    ->name('study-abroad.global-scholarship.show');

// Global Scholarship Section end here 


// India Entrance exam section start 


Route::get('/entrance-exams', [EntranceExamController::class, 'index'])
    ->name('entrance-exams.index');

Route::get('/entrance-exams-details/{slug}', [EntranceExamController::class, 'details'])
    ->name('entrance-exams-details.index');


// India Entrance exam section end


// News section start 

Route::get('/education-news', [CollegeNewsController::class, 'index'])
    ->name('college-news.index');

Route::get('/education-news/{slug}', [CollegeNewsController::class, 'show'])
    ->name('college-news.show');

// News section End




// Ask a questino sectiosn start 

Route::get('/questions', [QuestionController::class, 'index'])
    ->name('questions.index');

Route::get('/questions/ask', [QuestionController::class, 'create'])
    ->middleware('question.auth')
    ->name('questions.create');

Route::post('/questions', [QuestionController::class, 'store'])
    ->middleware('question.auth')
    ->name('questions.store');

Route::post('/questions/{slug}/answers', [QuestionController::class, 'storeAnswer'])
    ->middleware('question.auth')
    ->name('questions.answers.store');

Route::get('/questions/{slug}', [QuestionController::class, 'show'])
    ->name('questions.show');

// Ask a questino sectiosn end 



// New Registration for Study india page start


Route::prefix('study-india')->name('study-india.')->group(function () {
    Route::get('/register', [StudyIndiaAuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [StudyIndiaAuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/login', [StudyIndiaAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [StudyIndiaAuthController::class, 'sendLoginOtp'])
        ->middleware('throttle:10,1')
        ->name('login.send-otp');

    Route::get('/verify-otp', [StudyIndiaAuthController::class, 'showOtp'])
        ->name('otp.show');

    Route::post('/verify-otp', [StudyIndiaAuthController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('otp.verify');

    Route::post('/resend-otp', [StudyIndiaAuthController::class, 'resendOtp'])
        ->middleware('throttle:5,1')
        ->name('otp.resend');


    // Profile
    Route::get('/profile', [StudyIndiaAuthController::class, 'profile'])
        ->name('profile');

    Route::put('/profile', [StudyIndiaAuthController::class, 'updateProfile'])
        ->name('profile.update');

    // Account Settings
    Route::get('/account-settings', [StudyIndiaAuthController::class, 'settings'])
        ->name('settings');

    Route::put('/account-settings', [StudyIndiaAuthController::class, 'updateSettings'])
        ->name('settings.update');

    // Deactivate Account
    Route::post('/deactivate-account', [StudyIndiaAuthController::class, 'deactivateAccount'])
        ->middleware('throttle:3,1')
        ->name('deactivate');

    // Logout
    Route::post('/logout', [StudyIndiaAuthController::class, 'logout'])
        ->name('logout');

    Route::post('/profile/photo', [
        StudyIndiaAuthController::class,
        'updateProfilePhoto'
    ])->name('profile.photo.update');
});


// New Registration for Study india page End



// For study abroad Menu Bar Login , register nad logout Start


Route::post('/study-abroad/logout', [
    StudyAbroadApplicationController::class,
    'logout',
])->name('study-abroad.logout');

Route::post('/study-abroad/login/send-otp', [
    StudyAbroadApplicationController::class,
    'sendLoginOtp',
])
    ->middleware('throttle:5,1')
    ->name('study-abroad.login.send-otp');


Route::post('/study-abroad/profile', [
    StudyAbroadApplicationController::class,
    'logout',
]);

Route::prefix('study-abroad')->name('study-abroad.')->group(function () {

    // Profile
    Route::get('/profile', [StudyAbroadApplicationController::class, 'profile'])
        ->name('profile');

    Route::put('/profile/update', [StudyAbroadApplicationController::class, 'updateProfile'])
        ->name('profile.update');

    Route::post('/profile/photo', [StudyAbroadApplicationController::class, 'updateProfilePhoto'])
        ->name('profile.photo.update');

    // Account settings
    Route::get('/settings', [StudyAbroadApplicationController::class, 'settings'])
        ->name('settings');

    Route::put('/settings', [StudyAbroadApplicationController::class, 'updateSettings'])
        ->name('settings.update');

    Route::post('/deactivate', [StudyAbroadApplicationController::class, 'deactivateAccount'])
        ->name('deactivate');

    // Logout
    Route::post('/logout', [StudyAbroadApplicationController::class, 'logout'])
        ->name('logout');
});

// For study abroad Menu Bar Login , register nad logout End



// Study India - Write a Review Page

Route::prefix('study-india/reviews')
    ->name('study-india.reviews.')
    ->controller(StudyIndiaReviewController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/write', 'create')->name('create');

        Route::post('/store', 'store')->name('store');

        Route::get('/all', 'viewAll')->name('all');
    });


// Study India - Write a Review Page End


//  Study Abroad Reviews Page start


Route::prefix('study-abroad/reviews')
    ->name('study-abroad.reviews.')
    ->controller(StudyAbroadReviewController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/write', 'create')->name('create');
        Route::post('/store', 'store')
            ->middleware('throttle:5,1')
            ->name('store');
    });

Route::get(
    '/study-abroad/write-review',
    [StudyAbroadReviewController::class, 'create']
)->name('study-abroad.reviews.write');


//  Study Abroad Reviews Page End



// This is for study prefrence city and states

Route::get('/study-india/location/{type}/{slug}', [
    StudyIndiaController::class,
    'locationPage'
])->name('study-india.location');

// This is for study prefrence city and states end



// Universities courses page start

// Route::get('/study-india/universities-courses', function(){
//     return view('study-india.universities-courses.index');

// })->name('study-india.universities-courses');

Route::get(
    '/study-india/universities-courses',
    [StudyIndiaController::class, 'universitiesCourses']
)->name('study-india.universities-courses');

// Universities courses page end




// success-stories Start
Route::get('/success-stories', [SuccessStoryController::class, 'index'])
    ->name('success-stories.index');


// success-stories End

//  Common universities start here 
Route::get(
    '/universities/{slug}',
    [CommonUniversityController::class, 'show']
)->name('common-universities.show');


//  Common universities End here 




// india scholarships start here 
Route::get('/india-scholarships', [IndiaScholarshipController::class, 'index'])
    ->name('study-india.india-scholarships.index');
// india-scholarships End here 


// University Recognition Start 

Route::get('/university-recognition', [
    UniversityRecognitionController::class,
    'index'
])->name('university-recognition.index');

// University Recognition End


// All courses listing page Start
Route::get('/ignition-courses', [CommonCourseController::class, 'index'])
    ->name('ignition-courses.index');

// Individual course details page
Route::get('/ignition-courses/{slug}', [CommonCourseController::class, 'show'])
    ->name('ignition-courses.show');

// All courses listing page End

