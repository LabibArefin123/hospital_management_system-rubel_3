<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Frontend\FrontendHomeController;
use App\Http\Controllers\Frontend\FrontendDoctorController;
use App\Http\Controllers\Frontend\FrontendServiceController;
use App\Http\Controllers\Frontend\FrontendContactController;
use App\Http\Controllers\Frontend\FrontendAppointmentController;
use App\Http\Controllers\Frontend\FrontendPaymentController;
use App\Http\Controllers\Frontend\FrontendNewsletterController;

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceScheduleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SystemUserController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\RoleController;

// WELCOME PAGE
Route::get('/', [FrontendHomeController::class, 'index'])
    ->name('welcome');

// FRONTEND HOME / PROFILE / SEARCH PART
Route::get('/my-profile', [FrontendHomeController::class, 'profile'])->name('frontend.profile');
Route::get('/search-data', [FrontendHomeController::class, 'searchData'])->name('search.data');

// FRONTEND DOCTOR PART
Route::get('/our-doctors', [FrontendDoctorController::class, 'doctor'])->name('doctor');
Route::get('/doctor/{id}', [FrontendDoctorController::class, 'doctor_show'])->name('doctor.show');

// FRONTEND SERVICE PART
Route::get('/service', [FrontendServiceController::class, 'service'])->name('service');
Route::get('/service/{id}', [FrontendServiceController::class, 'service_show'])->name('service.show');

// FRONTEND APPOINTMENT PART
Route::get('/our-appointments', [FrontendAppointmentController::class, 'appointment'])->name('appointment');
Route::get('/appointments/doctor-filter', [FrontendAppointmentController::class, 'doctor_appointment_filter'])->name('appointment.doctor.filter');
Route::get('/appointments/service-filter', [FrontendAppointmentController::class, 'service_appointment_filter'])->name('appointment.service.filter');
Route::post('/appointment-store', [FrontendAppointmentController::class, 'appointment_store'])->name('appointment.store');

// FRONTEND PAYMENT PART
Route::get('/payment/{id}', [FrontendPaymentController::class, 'payment_page'])->name('payment.page');
Route::post('/payment-store', [FrontendPaymentController::class, 'payment_store'])->name('payment.store');

// FRONTEND CONTACT PART
Route::get('/contact-us', [FrontendContactController::class, 'contact'])->name('contact');
Route::post('/contact-store', [FrontendContactController::class, 'contact_store'])->name('contact.store');

// NEWSLETTER PART
Route::post('/newsletter/subscribe', [FrontendNewsletterController::class, 'newsletter_store'])->name('newsletter.store');

//Auth Routes
require __DIR__ . '/auth.php';

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

//Logout Routes
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/* AUTHENTICATED ROUTES*/
Route::group(['middleware' => ['auth', 'permission']], function () {

    //Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin-dashboard', [DashboardController::class, 'admin_dashboard'])->name('dashboard.admin');
    Route::get('/user-dashboard', [DashboardController::class, 'user_dashboard'])->name('dashboard.user');
    Route::get('/doctor-dashboard', [DashboardController::class, 'doctor_dashboard'])->name('dashboard.doctor');

    //User Profile Routes
    Route::get('/user_profile_show', [ProfileController::class, 'user_profile_show'])->name('system_users.user_profile_show');
    Route::get('/user_profile_edit', [ProfileController::class, 'user_profile_edit'])->name('system_users.user_profile_edit');
    Route::put('/user_profile_edit', [ProfileController::class, 'user_profile_update'])->name('system_users.user_profile_update');
    Route::get('ajax/appointment', [AjaxController::class, 'appointment'])->name('ajax.appointment');
    //Doctor Menu
    Route::resource('doctors', DoctorController::class);
    Route::resource('doctor-schedules', DoctorScheduleController::class);

    //Service Menu
    Route::resource('services', ServiceController::class);
    Route::resource('service-schedules', ServiceScheduleController::class);

    //Appointment Menu
    Route::post('appointments/cancel/{id}', [AppointmentController::class, 'appointment_cancel'])->name('appointments.cancel');
    Route::post('appointments/change-status/{id}', [AppointmentController::class, 'appointment_change'])->name('appointments.change');
    Route::resource('appointments', AppointmentController::class);

    //Payment Menu
    Route::resource('payments', PaymentController::class);

    //Contact Menu
    Route::resource('contacts', ContactController::class);

    //Setting menu
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::post('/permissions/delete-selected', [PermissionController::class, 'deleteSelected'])->name('permissions.deleteSelected');
    Route::get('system_users/patient-user/find/{id}', [SystemUserController::class, 'patient_user_find_by_id'])->name('system_users.patient_user_find_by_id');
    Route::get('system_users/patient-user/find', [SystemUserController::class, 'patient_user_find'])->name('system_users.patient_user_find');
    Route::post('system_users/patient-user/store', [SystemUserController::class, 'patient_user_store'])->name('system_users.patient_user_store');
    Route::get('system_users/data', [SystemUserController::class, 'user_data'])->name('system_users.user_data');
    Route::resource('system_users', SystemUserController::class);
    Route::post('/system_users/{user}/change-password', [SystemUserController::class, 'updatePassword'])->name('system_users.password.update');
    Route::resource('newsletters', NewsletterController::class);
});
