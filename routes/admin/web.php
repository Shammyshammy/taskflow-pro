<?php

use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\CrmController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\ManageAdminController;
use App\Http\Controllers\Admin\FrontendController;
use App\Http\Controllers\Admin\Settings\AppSettingsController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\IpaddressController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\ClearCacheController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\TimeLogController;
use Illuminate\Support\Facades\Route;

// ============================================
// ADMIN LOGIN ROUTES
// ============================================
Route::prefix('adminlogin')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('login', 'showLoginForm')->name('adminloginform')->middleware('adminguest');
        Route::post('login', 'adminlogin')->name('adminlogin');
        Route::post('logout', 'adminlogout')->name('adminlogout');
        Route::get('dashboard', 'validate_admin')->name('validate_admin');
        Route::get('validate_admin', 'showLoginForm')->name('adminloginvalidate')->middleware('adminguest');
    });
});

// ============================================
// TWO FACTOR AUTH
// ============================================
Route::controller(TwoFactorController::class)->group(function () {
    Route::get('admin/2fa', 'showTwoFactorForm')->name('2fa');
    Route::post('admin/twofa', 'verifyTwoFactor')->name('twofalogin');
});

// ============================================
// FORGOT PASSWORD
// ============================================
Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('admin/forgot-password', 'forgotPassword')->name('admin.forgetpassword');
    Route::post('admin/send-request', 'sendPasswordRequest')->name('sendpasswordrequest');
    Route::get('/admin/reset-password/{email}', 'resetPassword')->name('resetview');
    Route::post('/reset-password-admin', 'validateResetPasswordToken')->name('restpass');
});

// ============================================
// PROTECTED ADMIN ROUTES
// ============================================
Route::middleware(['isadmin', '2fa'])->prefix('admin')->group(function () {

    // ============================================
    // DASHBOARD & CORE ROUTES 
    // ============================================
    Route::controller(HomeController::class)->group(function () {
        Route::get('dashboard', 'index')->name('admin.dashboard');
        Route::get('dashboard/manageusers', 'manageusers')->name('admin.manageusers');
        Route::get('dashboard/settings', 'settings')->name('admin.settings');
        Route::get('dashboard/frontpage', 'frontpage')->name('admin.frontpage');
        Route::get('dashboard/adminprofile', 'adminprofile')->name('admin.adminprofile');
        Route::get('dashboard/reports', 'reports')->name('admin.reports');
        Route::get('dashboard/profile', 'adminprofile')->name('admin.profile');
        
        // User management - GET routes
        Route::get('dashboard/adduser', 'adduser')->name('adduser');
        Route::get('dashboard/user-details/{id}', 'viewuser')->name('viewuser');
        Route::get('dashboard/edit-user/{id}', 'edituser')->name('edituser');
        Route::get('dashboard/email-verify/{id}', 'emailverify')->name('emailverify');
        Route::get('dashboard/uublock/{id}', 'ublock');
        Route::get('dashboard/uunblock/{id}', 'unblock');
        Route::get('dashboard/resetpswd/{id}', 'resetpswd')->name('resetpswd');
        Route::get('dashboard/addmanager', 'addmanager')->name('addmanager');
        Route::get('dashboard/madmin', 'madmin')->name('madmin');
    });

    // ============================================
    // DASHBOARD & CORE ROUTES 
    // ============================================
    Route::put('dashboard/update-profile', [HomeController::class, 'updateProfile'])->name('admin.updateprofile');
    Route::put('dashboard/update-password', [HomeController::class, 'updatePassword'])->name('admin.updatepass');
    Route::put('dashboard/update-user/{id}', [HomeController::class, 'updateuser'])->name('admin.users.update');
    Route::delete('dashboard/delsystemuser/{id}', [HomeController::class, 'delsystemuser'])->name('delsystemuser');
    Route::post('dashboard/saveuser', [HomeController::class, 'saveuser'])->name('createuser');

    // ============================================
    // PROJECT MANAGEMENT ROUTES
    // ============================================
    Route::prefix('projects')->name('admin.projects.')->controller(ProjectController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
        Route::post('/{id}/status', 'updateStatus')->name('status');
    });

    // ============================================
    // TASK MANAGEMENT ROUTES
    // ============================================
    Route::prefix('tasks')->name('admin.tasks.')->controller(TaskController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
        Route::post('/{id}/status', 'updateStatus')->name('status');
        Route::post('/{id}/assign', 'assign')->name('assign');
    });

    // ============================================
    // DEPARTMENT MANAGEMENT ROUTES
    // ============================================
    Route::prefix('departments')->name('admin.departments.')->controller(DepartmentController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    // ============================================
    // TIME LOG ROUTES
    // ============================================
    Route::prefix('time-logs')->name('admin.time-logs.')->controller(TimeLogController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });

    // ============================================
    // ADMIN MANAGEMENT ROUTES
    // ============================================
    Route::controller(ManageAdminController::class)->group(function () {
        Route::get('dashboard/unblock/{id}', 'unblockadmin');
        Route::get('dashboard/ublock/{id}', 'blockadmin');
        Route::get('dashboard/deleletadmin/{id}', 'deleteadminacnt')->name('deleteadminacnt');
        Route::post('dashboard/editadmin', 'editadmin')->name('editadmin');
        Route::get('dashboard/adminchangepassword', 'adminchangepassword');
        Route::post('dashboard/adminupdatepass', 'adminupdatepass')->name('adminupdatepass');
        Route::get('dashboard/resetadpwd/{id}', 'resetadpwd')->name('resetadpwd');
        Route::post('dashboard/sendmail', 'sendmail')->name('sendmailtoadmin');
        Route::post('dashboard/changestyle', 'changestyle')->name('changestyle');
        Route::post('dashboard/saveadmin', 'saveadmin');
        Route::post('dashboard/update-profile', 'updateadminprofile')->name('upadprofile');
    });

    // ============================================
    // FRONTEND MANAGEMENT ROUTES
    // ============================================
    Route::controller(FrontendController::class)->group(function () {
        Route::post('dashboard/savefaq', 'savefaq')->name('savefaq');
        Route::post('dashboard/savetestimony', 'savetestimony')->name('savetestimony');
        Route::post('dashboard/saveimg', 'saveimg')->name('saveimg');
        Route::post('dashboard/savecontents', 'savecontents')->name('savecontents');
        Route::post('dashboard/updatefaq', 'updatefaq')->name('updatefaq');
        Route::post('dashboard/updatetestimony', 'updatetestimony')->name('updatetestimony');
        Route::post('dashboard/updatecontents', 'updatecontents')->name('updatecontents');
        Route::post('dashboard/updateimg', 'updateimg')->name('updateimg');
        Route::get('dashboard/delfaq/{id}', 'delfaq');
        Route::get('dashboard/deltestimony/{id}', 'deltest');
        Route::get('dashboard/privacy-policy', 'termspolicy')->name('termspolicy');
        Route::post('dashboard/privacy-policy', 'savetermspolicy')->name('savetermspolicy');
    });

    // ============================================
    // KYC ROUTES
    // ============================================
    Route::controller(KycController::class)->group(function () {
        Route::post('dashboard/processkyc', 'processKyc')->name('processkyc');
    });

    // ============================================
    // CRM ROUTES 
    // ============================================
    Route::controller(CrmController::class)->group(function () {
        Route::post('dashboard/crm/update-user-status', 'updateuser')->name('crm.updateuser');
        Route::get('dashboard/convert/{id}', 'convert')->name('convert');
        Route::post('dashboard/assign', 'assign')->name('assignuser');
    });

    // ============================================
    // IP ADDRESS ROUTES
    // ============================================
    Route::controller(IpaddressController::class)->group(function () {
        Route::get('dashboard/ipaddress', 'index')->name('ipaddress');
        Route::get('dashboard/allipaddress', 'getaddress')->name('allipaddress');
        Route::get('dashboard/delete-ip/{id}', 'deleteip')->name('deleteip');
        Route::post('dashboard/add-ip', 'addipaddress')->name('addipaddress');
    });

    // ============================================
    // APP SETTINGS ROUTES
    // ============================================
    Route::controller(AppSettingsController::class)->group(function () {
        Route::put('dashboard/updatewebinfo', 'updatewebinfo')->name('admin.updatewebinfo');
        Route::put('dashboard/updatepreference', 'updatepreference')->name('updatepreference');
        Route::put('dashboard/updateemail', 'updateemail')->name('updateemailpreference');
        Route::get('dashboard/settings/app-settings', 'appsettingshow')->name('appsettingshow');
        Route::post('update-theme', 'updateTheme')->name('theme.update');
    });

    // ============================================
    // NOTIFICATION ROUTES
    // ============================================
    Route::prefix('notifications')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('admin.notifications');
        Route::get('/send-message', [AdminNotificationController::class, 'showSendMessageForm'])->name('admin.send.message.form');
        Route::post('/send-message', [AdminNotificationController::class, 'sendMessage'])->name('admin.send.message');
        Route::get('/mark-read/{id}', [AdminNotificationController::class, 'markAsRead'])->name('admin.markasread');
        Route::get('/mark-all-read', [AdminNotificationController::class, 'markAllAsRead'])->name('admin.markallasread');
        Route::get('/delete/{id}', [AdminNotificationController::class, 'delete'])->name('admin.deletenotification');
        Route::get('/count', [AdminNotificationController::class, 'getUnreadCount'])->name('admin.notifications.count');
    });

    // ============================================
    // CLEAR CACHE
    // ============================================
    Route::get('dashboard/clearcache', [ClearCacheController::class, 'clearcache'])->name('clearcache');

    // ============================================
    // MEMBERSHIP ROUTES 
    // ============================================
    Route::controller(MembershipController::class)->group(function () {
        Route::get('/courses', 'showCourses')->name('courses');
        Route::post('/add-course', 'addCourse')->name('addcourse');
        Route::patch('/update-course', 'updateCourse')->name('updatecourse');
        Route::get('/delete-course/{id}', 'deleteCourse')->name('deletecourse');
        Route::get('/courses-lessons/{id}', 'showLessons')->name('lessons');
        Route::post('/add-lesson', 'addLesson')->name('addlesson');
        Route::patch('/update-lesson', 'updateLesson')->name('updatedlesson');
        Route::get('/delete-lesson/{id}', 'deleteLesson')->name('deletelesson');
        Route::get('/categories', 'category')->name('categories');
        Route::post('/add-category', 'addCategory')->name('addcategory');
        Route::get('/delete-cat/{id}', 'deleteCategory')->name('deletecategory');
        Route::get('lessons-without-course', 'lessonWithoutCourse')->name('less.nocourse');
    });
});