<?php

use App\Http\Controllers\Clientcontroller;
use App\Http\Middleware\Authcheck;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Admincontroller;
use App\Http\Controllers\Freelancercontroller;

// Authentication Routes
Route::controller(AuthController::class)->group(function () {
    // Signup create Route
    Route::get('/user/signup/create', 'Signup_create');
    // Signup Store Route
    Route::post('/user/signup/store', 'Signup_store');
    //OTP Show Route
    Route::get('/user/otp/create', 'showotp');
    // OTP Store Route
    Route::post('/user/otp/verify', 'verifyotp');
    //OTP Resend Route
    Route::post('/user/otp/resend', 'resendotp');
    // Signin create Route
    Route::get('/user/login', 'signin_create');
    // Signin Store Route
    Route::post('/user/signin/store', 'signin_store');
    // Logout create Route
    Route::get('/user/logout', 'logout_create');
    //forgot password create Route
    Route::get('/user/forgotpassword/create', 'forgotpassword_create');
    //forgot password store Route
    Route::post('/user/forgotpassword/store', 'forgotpassword_store');
    // Reset password create Route
    Route::get('/user/resetpassword/create/{token}', 'resetpassword_create');
    // Reset password store Route
    Route::post('/user/resetpassword/store', 'resetpassword_store');
});

// Developer Routes
Route::controller(DeveloperController::class)->group(function () {
    // Developer Dashboard Route
    Route::get('/developer/dashboard', 'dev_index')->middleware(Authcheck::class);
    // Developer Profile Route
    Route::get('/developer/profile', 'dev_profile')->middleware(Authcheck::class);
    // Developer Settings Route
    Route::get('/developer/profile/edit/{id}', 'dev_edit_settings')->middleware(Authcheck::class);
    //Update Store Route
    Route::post('/user/update/store', 'dev_update_store');
    // Developer Projects Route
    Route::get('/developer/projects', 'dev_projects')->middleware(Authcheck::class);
    // Developer Notifications Route
    Route::get('/developer/notifications', 'dev_notifications')->middleware(Authcheck::class);
    // Developer Certificate Route
    Route::get('/developer/certificate', 'dev_certificate')->middleware(Authcheck::class);
    // Show certificate request form
    Route::post('/developer/certificate/request', 'ceretificate_store');
    // Developer Tasks Route
    Route::get('/developer/myproject', 'dev_myproject')->middleware(Authcheck::class);
    // Developer Apply Project Route
    Route::get('/developer/applyproject/{id}', 'dev_applyproject')->middleware(Authcheck::class);
    // Developer Apply Project Store Route
    Route::post('/developer/applyproject/store', 'dev_applyproject_store');
    // Developer Apply Project Request Route   
    Route::get('/developer/apply/project/request', 'dev_projects_request');
    //Developer My Tasks
    Route::get('/developer/mytask', 'Show_task');
    //Developer My Tasks Store
    Route::post('/developer/mytask/store', 'submit_task');
    // Download Certificate Route
    Route::get('/developer/certificate/download/{id}', 'download_certificate');
});
// Owner Routes
Route::controller(OwnerController::class)->group(function () {
    // Owner Dashboard Route
    Route::get('/owner/dashboard', 'owner_index')->middleware(Authcheck::class);
    // Owner Profile Route
    Route::get('/owner/feedback', 'owner_feedback')->middleware(Authcheck::class);
    // DOWNLOAD SUBMISSION Route
    Route::get('/submissions/download{id}', 'downloadSubmission');
    // Owner Profile Route
    Route::get('/owner/profile/create', 'owner_profile')->middleware(Authcheck::class);
    // Owner Settings Route
    Route::get('/owner/profile/edit/{id}', 'owner_edit_settings')->middleware(Authcheck::class);
    //Update Store Route
    Route::post('/owner/update/store', 'owner_update_store')->middleware(Authcheck::class);
    // Owner Projects Route
    Route::get('/owner/projects', 'owner_myproject')->middleware(Authcheck::class);
    // Owner Add Project Route
    Route::post('/owner/addproject', 'owner_addproject');
    // Owner Notifications Route
    Route::get('/owner/notifications', 'owner_notifications')->middleware(Authcheck::class);
    // Owner Certificate Route
    Route::get('/owner/certificate', 'owner_certificate')->middleware(Authcheck::class);
    // Owner Tasks Route
    Route::get('/owner/tasks', 'owner_tasks')->middleware(Authcheck::class);
    //ownerTasks Route
    Route::post('/owner/tasks/add', 'owner_add_tasks');
    // owner complete task Route
    Route::get('/owner/complete-task/{id}', 'owner_complete_task');
    // owner delete task Route
    Route::get('/owner/delete-task/{id}', 'destroy');
    // Owner Team Route
    Route::get('/owner/team', 'owner_team')->middleware(Authcheck::class);
    // Owner Add Team Route
    Route::post('/owner/add_team_store', 'add_team_store');
    // Owner Application Route
    Route::get('/owner/application', 'owner_application')->middleware(Authcheck::class);
    // Accept request
    Route::get('/owner/accept-request/{id}', 'owner_accept_request')->middleware(Authcheck::class);
    // Reject request
    Route::get('/owner/reject-request/{id}', 'owner_reject_request')->middleware(Authcheck::class);
    // Feedback submit Route
    Route::post('/feedback/submit/store', 'feebackstore');
    // Certificate Approved Routes
    Route::get('/certificate/request/approved/{id}', 'approve');
    // Certificate Reject Routes
    Route::get('/certificate/request/reject/{id}', 'reject');
    // Contributor submits request
    Route::post('/certificate/store', 'store');
    // Owner views all requests
    Route::get('/owner/certificates', 'index');
    // Owner approves/rejects
    Route::get('/certificate/{certificate}/approve', 'approve');
    Route::get('/certificate/{certificate}/reject', 'reject');
});

// Admin Routes
Route::controller(Admincontroller::class)->group(function () {
    // Admin Dashboard Route
    Route::get('/admin/dashboard', 'adminindex');
    // Dev_collab_about Route
    Route::get('/dev_collab/about', 'Dev_about');
    // Dev_collab_index Route
    Route::get('/', 'Dev_index');
    // Admin Register Route
    Route::get('/admin/register', 'admin_register');
    // Admin Register Store Route
    Route::post('/admin/register/store', 'admin_register_store');
});

// freelancer Routes
Route::controller(Freelancercontroller::class)->group(function () {
    // freelancer Dashboard Route
    Route::get('/freelance/dashboard', 'freelancer_index');
});

//client Routes
Route::controller(Clientcontroller::class)->group(function () {
    // client Dashboard Route
    Route::get('/client/dashboard', 'client_index');
});