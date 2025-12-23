<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/verify-otp', [RegisterController::class, 'showOtpForm'])->name('verify.otp');
Route::post('/verify-otp', [RegisterController::class, 'verifyOtp'])->name('verify.otp.submit');


Route::get('/mypassword', 'Admin\UserController@passwordUpdate');

// Guest
Route::get('/complaints', 'Guest\ComplaintController@index')->name('guest.index');
Route::get('/complaints/create', 'Guest\ComplaintController@create')->name('guest.create');
Route::post('/complaints', 'Guest\ComplaintController@store')->name('guest.complaints.store');
Route::get('/complaints/{complaint:uuid}', 'Guest\ComplaintController@show')->name('guest.complaints.show');
Route::get('/contact', function () {
    return view('guest.contact');
})->name('contact');

Route::get('/search', function () {
    return view('guest.search');
});

Route::get('/contact/create', 'ContactController@create')->name('contact.create');

Route::get('/search-complaint', 'SearchController@search')->name('complaints.search');

Route::post('/complaints/create/dropzone-store', 'DropzoneController@dropzoneStore')->name('guest.complaints.dropzone.store');

Route::post('get-cities-by-state', 'AjaxController@getCity')->name('get.cities');
Route::post('get-districts-by-city', 'AjaxController@getDistrict')->name('get.districts');
Route::post('get-panels-by-district', 'AjaxController@getPanel')->name('get.panels');

Route::middleware(['auth', 'can:superadmin-views'])->group(function () {
    // Superadmin
    Route::get('/superadmin/dashboard', 'Superadmin\DashboardController@index')->name('superadmin.dashboard');
});

Route::middleware(['auth', 'can:admin-views'])->group(function () {
    // Admin
    Route::get('/admin/dashboard', 'Admin\DashboardController@index')->name('admin.dashboard');

    // Admin - complaint
    Route::get('/admin/complaints', 'Admin\ComplaintController@index')->name('admin.complaints');
    Route::get('/admin/complaints/{complaint:uuid}', 'Admin\ComplaintController@show')->name('admin.complaints.show');
    Route::get('/admin/complaints/{complaint:uuid}/edit', 'Admin\ComplaintController@edit')->name('admin.complaints.edit');
    Route::post('/admin/complaints/{complaint:uuid}/update', 'Admin\ComplaintController@update')->name('admin.complaints.update');

    // Admin - account
    Route::get('/admin/users', 'Admin\UserController@index')->name('admin.users.index');
    Route::get('/admin/users/create', 'Admin\UserController@create')->name('admin.users.create');
    Route::post('/admin/users/store', 'Admin\UserController@store')->name('admin.users.store');
    Route::post('/users/remove/{id}', 'Admin\UserController@destroy')->name('admin.users.destroy');


    Route::get('/admin/users/profile', 'Admin\UserController@profile')->name('admin.users.profile');
    Route::post('/admin/users/profile/{user}/update', 'Admin\UserController@profileUpdate')->name('admin.users.profile.update');
    Route::post('/admin/users/profile/upload', 'Admin\UserController@upload')->name('admin.users.profile.upload');
    Route::get('/admin/users/password', 'Admin\UserController@password')->name('admin.users.password');
    Route::post('/admin/users/password/{user}/update', 'Admin\UserController@passwordUpdate')->name('admin.users.password.update');

    Route::get('/admin/users/{user:uuid}', 'Admin\UserController@show')->name('admin.users.show');


    // Admin - panel
    Route::get('/admin/panels/', 'Admin\PanelController@index')->name('admin.panels.index');
    Route::get('/admin/panels/create', 'Admin\PanelController@create')->name('admin.panels.create');
    Route::post('/admin/panels/create', 'Admin\PanelController@store')->name('admin.panels.store');

    // Admin - Person In Charge
    Route::get('/admin/person-in-charges/', 'Admin\PersonInChargeController@index')->name('admin.person_in_charges.index');
    Route::get('/admin/person-in-charges/create', 'Admin\PersonInChargeController@create')->name('admin.person_in_charges.create');
    Route::post('/admin/person-in-charges/create', 'Admin\PersonInChargeController@store')->name('admin.person_in_charges.store');

    // Admin - place : state
    Route::get('/admin/states', 'Admin\StateController@index')->name('admin.states.index');
    Route::get('/admin/states/create', 'Admin\StateController@create')->name('admin.states.create');
    Route::post('/admin/states/create', 'Admin\StateController@store')->name('admin.states.store');

    // Admin - place : city
    Route::get('/admin/cities', 'Admin\CityController@index')->name('admin.cities.index');
    Route::get('/admin/cities/create', 'Admin\CityController@create')->name('admin.cities.create');
    Route::post('/admin/cities/create', 'Admin\CityController@store')->name('admin.cities.store');

    // Admin - place : district
    Route::get('/admin/districts', 'Admin\DistrictController@index')->name('admin.districts.index');
    Route::get('/admin/districts/create', 'Admin\DistrictController@create')->name('admin.districts.create');
    Route::post('/admin/districts/create', 'Admin\DistrictController@store')->name('admin.districts.store');

    // Admin - notification
    Route::get('admin/notifications', 'Admin\NotificationController@notifications')->name('admin.notifications');

    // Route::prefix('admin')->name('admin.')->group(function () {
    //     Route::resource('department', DepartmentController::class);
    // });

    // Admin - department
    Route::resource('department', App\Http\Controllers\Admin\DepartmentController::class);
    Route::get('/admin/department/create', [App\Http\Controllers\Admin\DepartmentController::class, 'create'])->name('admin.department.create');
    Route::get('/admin/department/list', [App\Http\Controllers\Admin\DepartmentController::class, 'index'])->name('admin.department.index');
    Route::post('/admin/department/store', [App\Http\Controllers\Admin\DepartmentController::class, 'store'])->name('admin.department.store');
    Route::get('/admin/department/edit/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'edit'])->name('admin.department.edit');
    Route::get('/admin/department/show/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'show'])->name('admin.department.show');
    Route::delete('/admin/department/destroy/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'destroy'])->name('admin.department.destroy');
    Route::put('/admin/department/update/{id}', [App\Http\Controllers\Admin\DepartmentController::class, 'update'])->name('admin.department.update');



    // Admin - section
    Route::resource('section', App\Http\Controllers\Admin\SectionController::class);
    Route::get('/admin/section/create', [App\Http\Controllers\Admin\SectionController::class, 'create'])->name('admin.section.create');
    Route::get('/admin/section/list', [App\Http\Controllers\Admin\SectionController::class, 'index'])->name('admin.section.index');
    Route::post('/admin/section/store', [App\Http\Controllers\Admin\SectionController::class, 'store'])->name('admin.section.store');
    Route::get('/admin/section/edit/{id}', [App\Http\Controllers\Admin\SectionController::class, 'edit'])->name('admin.section.edit');
    Route::get('/admin/section/show/{id}', [App\Http\Controllers\Admin\SectionController::class, 'show'])->name('admin.section.show');
    Route::delete('/admin/section/destroy/{id}', [App\Http\Controllers\Admin\SectionController::class, 'destroy'])->name('admin.section.destroy');
    Route::put('/admin/section/update/{id}', [App\Http\Controllers\Admin\SectionController::class, 'update'])->name('admin.section.update');

    // Admin - office
    Route::resource('office', App\Http\Controllers\Admin\OfficeController::class);
    Route::get('/admin/office/create', [App\Http\Controllers\Admin\OfficeController::class, 'create'])->name('admin.office.create');
    Route::get('/admin/office/list', [App\Http\Controllers\Admin\OfficeController::class, 'index'])->name('admin.office.index');
    Route::post('/admin/office/store', [App\Http\Controllers\Admin\OfficeController::class, 'store'])->name('admin.office.store');
    Route::get('/admin/office/edit/{id}', [App\Http\Controllers\Admin\OfficeController::class, 'edit'])->name('admin.office.edit');
    Route::get('/admin/office/show/{id}', [App\Http\Controllers\Admin\OfficeController::class, 'show'])->name('admin.office.show');
    Route::delete('/admin/office/destroy/{id}', [App\Http\Controllers\Admin\OfficeController::class, 'destroy'])->name('admin.office.destroy');
    Route::put('/admin/office/update/{id}', [App\Http\Controllers\Admin\OfficeController::class, 'update'])->name('admin.office.update');
});


Route::middleware(['auth', 'can:officer-views'])->group(function () {
    // Officer
    Route::get('/officer/dashboard', 'Officer\DashboardController@index')->name('officer.dashboard');

    // Officer - complaint
    Route::get('/officer/complaints', 'Officer\ComplaintController@index')->name('officer.complaints.index');
    Route::get('/officer/complaints/pick', 'Officer\ComplaintController@pick')->name('officer.complaints.pick');
    Route::get('/officer/complaints/create', 'Officer\ComplaintController@create')->name('officer.complaints.create');
    Route::post('/officer/complaint/store', 'Officer\ComplaintController@store')->name('officer.complaints.store');
    Route::post('/officer/complaints/{complaint}/select', 'Officer\ComplaintController@select')->name('officer.complaints.select');
    Route::get('/officer/complaints/{complaint:uuid}', 'Officer\ComplaintController@show')->name('officer.complaints.show');
    Route::get('/officer/complaints/{complaint:uuid}/edit', 'Officer\ComplaintController@edit')->name('officer.complaints.edit');
    Route::post('/officer/complaints/{complaint:uuid}/update', 'Officer\ComplaintController@update')->name('officer.complaints.update');

    Route::post('/officer/section', 'Officer\ComplaintController@getSection')->name('officer.complaints.getSection');
    Route::post('/officer/office', 'Officer\ComplaintController@getOffice')->name('officer.complaints.getOffice');
    Route::post('/officer/officer', 'Officer\ComplaintController@getOfficer')->name('officer.complaints.getOfficer');

    // Officer - account
    Route::get('/officer/account/profile', 'Officer\UserController@profile')->name('officer.users.profile');
    Route::get('/officer/account/password', 'Officer\UserController@password')->name('officer.users.password');

    Route::post('/officer/account/profile/{user}/update', 'Officer\UserController@profileUpdate')->name('officer.users.profile.update');
    Route::post('/officer/account/profile/upload', 'Officer\UserController@upload')->name('officer.users.profile.upload');
    Route::get('/officer/account/password', 'Officer\UserController@password')->name('officer.users.password');
    Route::post('/officer/account/password/{user}/update', 'Officer\UserController@passwordUpdate')->name('officer.users.password.update');

    // Officer - comment
    Route::post('/officer/comments/store', 'Officer\CommentController@store')->name('comment.add');
    Route::post('/officer/comments/reply/store', 'Officer\CommentController@replyStore')->name('reply.add');

    // Officer - notification
    Route::get('officer/notifications', 'Officer\NotificationController@notifications')->name('officer.notifications');

});

Route::middleware(['auth', 'can:staff-views'])->group(function () {
    // Staff
    Route::get('/staff/dashboard', 'Staff\DashboardController@index')->name('staff.dashboard');
    Route::get('/complaints', 'Staff\ComplaintController@index')->name('staff.complaints.index');
    Route::get('/staff/complaints/pick', 'Staff\ComplaintController@pick')->name('staff.complaints.pick');
    Route::get('/staff/complaints/create', 'Staff\ComplaintController@create')->name('staff.complaints.create');
    Route::post('/complaints/create', 'Staff\ComplaintController@store')->name('staff.complaints.store');
    Route::post('/complaints/{id}', 'Staff\ComplaintController@update')->name('staff.complaints.update');
    Route::get('/staff/complaints/{complaint:uuid}', 'Staff\ComplaintController@show')->name('staff.complaints.show');
    Route::post('/section', 'Staff\ComplaintController@getSection')->name('staff.complaints.getSection');
    Route::post('/office', 'Staff\ComplaintController@getOffice')->name('staff.complaints.getOffice');
    Route::post('/officer', 'Staff\ComplaintController@getOfficer')->name('staff.complaints.getOfficer');
    Route::get('/complaints/{complaint:uuid}/edit', 'Staff\ComplaintController@edit')->name('staff.complaints.edit');
    Route::get('/complaint/reopen/{id}', 'Staff\ComplaintController@reopen')->name('staff.complaints.reopen');

    Route::get('/complaint', 'Guest\ComplaintController@index')->name('guest.index');


    // Staff - account
    Route::get('/staff/account/profile', 'Staff\UserController@profile')->name('staff.users.profile');
    Route::get('/staff/account/password', 'Staff\UserController@password')->name('staff.users.password');

    Route::post('/staff/account/profile/{user}/update', 'Staff\UserController@profileUpdate')->name('staff.users.profile.update');
    Route::post('/staff/account/profile/upload', 'Staff\UserController@upload')->name('staff.users.profile.upload');
    Route::get('/staff/account/password', 'Staff\UserController@password')->name('staff.users.password');
    Route::post('/staff/account/password/{user}/update', 'Staff\UserController@passwordUpdate')->name('staff.users.password.update');

    Route::get('/complaints/{complaint:uuid}', 'Guest\ComplaintController@show')->name('guest.complaints.show');

});
