<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadDashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentCareController;
use App\Http\Controllers\CourseInstanceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\OutstandingController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\PrivateHoursController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\CourseAdminController;
use App\Http\Controllers\Admin\AdminCourseInstanceController;
use App\Http\Controllers\Admin\EnglishLevelController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\PatchAdminController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\PaymentPolicyController;
use App\Http\Controllers\Admin\InstallmentApprovalController;
use App\Http\Controllers\Admin\OutstandingAdminController;
use App\Http\Controllers\Admin\OffersController;
use App\Http\Controllers\Admin\LevelPackageController;
use App\Http\Controllers\Admin\PrivateBundleController;
use App\Http\Controllers\Admin\AdminSalesController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\AdminRefundController;
use App\Http\Controllers\Admin\TestFeeAdminController;
use App\Http\Controllers\Admin\CertificateAdminController;
use App\Http\Controllers\ServiceSaleController;
use App\Http\Controllers\Admin\ContractTypeAdminController;
use App\Http\Controllers\Admin\BranchAdminController;

use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Teacher\TeacherAttendanceController;
use App\Http\Controllers\Teacher\TeacherReportController;

// ─────────────────────────────────────────────────────────────────
// Public
// ─────────────────────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
});

// ─────────────────────────────────────────────────────────────────
// Authenticated — General
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─────────────────────────────────────────────────────────────────
// Customer Service — Leads
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'permission:leads.view'])
    ->group(function () {

        Route::get('/leads/dashboard', [LeadDashboardController::class, 'index'])->name('leads.dashboard');
        Route::get('/leads/public',    [LeadController::class, 'publicLeads'])->name('leads.public');
        Route::get('/leads/archived',  [LeadController::class, 'archived'])->name('leads.archived');

        Route::get('/leads/{leadId}/history', [LeadController::class, 'history'])->name('leads.history');

        // Dropdowns (used in forms — view permission is enough)
        Route::get('/levels/{courseId}',   fn($id) => \App\Models\Academic\Level::where('course_template_id', $id)->get());
        Route::get('/sublevels/{levelId}', fn($id) => \App\Models\Academic\Sublevel::where('level_id', $id)->get());
    });

Route::middleware(['auth', 'permission:leads.create'])
    ->group(function () {
        Route::post('/leads',                  [LeadController::class, 'store'])->name('leads.store');
        Route::post('/leads/{id}/assign',      [LeadController::class, 'assign'])->name('leads.assign');
        Route::post('/leads/update-status',    [LeadController::class, 'updateStatus'])->name('leads.update.status');
    });

Route::middleware(['auth', 'permission:leads.edit'])
    ->group(function () {
        Route::get('/leads',          [LeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/create',   [LeadController::class, 'create'])->name('leads.create');
        Route::get('/leads/{lead}',   [LeadController::class, 'show'])->name('leads.show');
        Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])->name('leads.edit');
        Route::put('/leads/{lead}',   [LeadController::class, 'update'])->name('leads.update');
        Route::patch('/leads/{lead}', [LeadController::class, 'update']);

        Route::post('/leads/{lead}/service-sales',   [ServiceSaleController::class, 'store'])->name('leads.service-sales.store');
        Route::get('/service-sales/{id}/receipt',    [ServiceSaleController::class, 'receipt'])->name('service-sales.receipt');
    });

Route::middleware(['auth', 'permission:leads.delete'])
    ->group(function () {
        Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    });

// ─────────────────────────────────────────────────────────────────
// Customer Service — Registration
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'permission:enrollment.create'])
    ->group(function () {
        Route::get('/registration/from-lead/{lead_id}', [RegistrationController::class, 'createFromLead'])->name('registration.from.lead');
        Route::post('/registration/store',              [RegistrationController::class, 'store'])->name('registration.store');
        Route::get('/registration/check-status/{enrollmentId}', [RegistrationController::class, 'checkApprovalStatus'])->name('registration.check-status');
        Route::get('/registration/pending/{enrollmentId}', [RegistrationController::class, 'pending'])->name('registration.pending');
        Route::get('/near-completion', [StudentCareController::class, 'nearCompletion'])->name('near-completion');

        Route::get('/cs/postponed',               [StudentCareController::class, 'csPostponed'])->name('cs.postponed');
        Route::get('/enrollments/{id}/invoice', [RegistrationController::class, 'showInvoice'])->name('cs.enrollment.invoice');
        Route::get('/enrollments/{id}/receipt', [RegistrationController::class, 'showReceipt'])->name('cs.enrollment.receipt');
        Route::get('/leads/{leadId}/invoice', [\App\Http\Controllers\LeadController::class, 'showInvoice'])->name('leads.invoice');
        Route::get('/leads/{leadId}/receipt', [\App\Http\Controllers\LeadController::class, 'showReceipt'])->name('leads.receipt');
        
        Route::get('/refunds',  [RefundController::class, 'index'])->name('refunds.index');
        Route::post('/refunds', [RefundController::class, 'store'])->name('refunds.store');

        // AJAX helpers used inside the registration form
        Route::post('/patch-options',                    [RegistrationController::class, 'getPatchOptions'])->name('patch.options');
        Route::get('/patch-options/{courseId}',          [RegistrationController::class, 'getPatchOptionsLegacy']);
        Route::post('/calculate-price',                 [RegistrationController::class, 'calculatePrice']);
        Route::post('/available-teachers',              [RegistrationController::class, 'getAvailableTeachers']);
        Route::post('/teacher-schedule',                [RegistrationController::class, 'getTeacherSchedule']);
        Route::post('/get-material',                    [RegistrationController::class, 'getMaterial']);
        Route::get('/level-packages/{courseId}', [RegistrationController::class, 'getLevelPackages']);
    });

// ─────────────────────────────────────────────────────────────────
// CS Leader — team oversight (Admin + CS Leader only, own branch)
// ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'cs.leader'])
    ->group(function () {
        // Reuses the admin sales dashboard (branch-scoped via the Employee
        // global scope) — leaderboard + per-CS registrations & calls.
        Route::get('/team/sales', [AdminSalesController::class, 'index'])->name('team.sales');
        Route::get('/team/sales/cs-revenue', [AdminSalesController::class, 'csRevenue'])->name('team.sales.cs-revenue');
        // All leads across the branch, with the owning CS + a CS filter.
        Route::get('/team/leads', [LeadController::class, 'teamLeads'])->name('team.leads');
    });

// ─────────────────────────────────────────────────────────────────
// Customer Service — Sales & Outstanding
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'permission:financial.view'])
    ->prefix('sales')
    ->name('sales.')
    ->group(function () {
        Route::get('/',              [SalesController::class, 'index'])->name('index');
        Route::get('/daily',         [SalesController::class, 'dailyBreakdown'])->name('daily');
        Route::get('/patch/{patch}', [SalesController::class, 'byPatch'])->name('by-patch');
    });

Route::middleware(['auth', 'permission:financial.view'])
    ->prefix('outstanding')
    ->name('outstanding.')
    ->group(function () {
        Route::get('/', [OutstandingController::class, 'index'])->name('index');
    });

Route::middleware(['auth', 'permission:financial.create'])
    ->prefix('outstanding')
    ->name('outstanding.')
    ->group(function () {
        Route::post('/{enrollment}/pay', [OutstandingController::class, 'recordPayment'])->name('pay');
    });

// ─────────────────────────────────────────────────────────────────
// Student Care
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'permission:enrollment.view'])
    ->prefix('student-care')
    ->name('student-care.')
    ->group(function () {

        Route::get('/dashboard',     [StudentCareController::class, 'dashboard'])->name('dashboard');
        Route::get('/waiting-list',  [StudentCareController::class, 'waitingList'])->name('waiting-list');
        Route::post('/waiting-list/{id}/cancel', [StudentCareController::class, 'cancelWaiting'])->name('waiting.cancel');        Route::get('/outstanding',   [StudentCareController::class, 'outstanding'])->name('outstanding');
        Route::get('/postponed',     [StudentCareController::class, 'postponed'])->name('postponed');

        Route::get('/course-instances/create', [CourseInstanceController::class, 'create'])->name('instances.create');
        Route::get('/time-slots-for-pair',     [CourseInstanceController::class, 'getTimeSlotsForPair'])->name('time-slots-for-pair');
        Route::get('/occupied-slots',          [CourseInstanceController::class, 'getOccupiedSlots'])->name('occupied-slots');

        Route::get('/course-instances',      [CourseInstanceController::class, 'index'])->name('instances');
        Route::get('/course-instances/{id}', [CourseInstanceController::class, 'show'])->name('instances.show');

        Route::get('/teachers/by-course/{courseId}',       [CourseInstanceController::class, 'getTeachersByCourse'])->name('teachers.by-course');
        Route::get('/teachers/by-course-level/{levelId}',  [CourseInstanceController::class, 'getTeachersByLevel'])->name('teachers.by-level');
        Route::get('/teacher-free-dates', [CourseInstanceController::class, 'getTeacherFreeDates']);

        Route::get('/attendance-live',       [AttendanceController::class, 'liveStatus'])->name('attendance.live');
        Route::get('/attendance/{session}',  [AttendanceController::class, 'show'])->name('attendance.show');
        Route::post('/attendance/{session}', [AttendanceController::class, 'store'])->name('attendance.store');

        Route::get('/instance/{id}/schedule-data', [CourseInstanceController::class, 'getScheduleData'])->name('instance.schedule-data');
        Route::get('/time-slots',                  fn() => \App\Models\Academic\TimeSlot::all())->name('time-slots');

        Route::get('/levels/{courseId}',   fn($id) => \App\Models\Academic\Level::where('course_template_id', $id)->get());
        Route::get('/sublevels/{levelId}', fn($id) => \App\Models\Academic\Sublevel::where('level_id', $id)->get());

    });

Route::middleware(['auth', 'permission:enrollment.create'])
    ->prefix('student-care')
    ->name('student-care.')
    ->group(function () {
        Route::post('/assign',                        [StudentCareController::class, 'assign'])->name('assign');
        Route::post('/package/continue/{enrollmentId}', [StudentCareController::class, 'continuePackage'])->name('package.continue');
        Route::post('/course-instances/store',        [CourseInstanceController::class, 'storeInstance'])->name('instance.store');
        Route::get('/course-instances/{id}/edit',    [CourseInstanceController::class, 'edit'])->name('instances.edit');
        Route::put('/course-instances/{id}',         [CourseInstanceController::class, 'updateInstance'])->name('instance.update');
        Route::post('/enrollments/{id}/postpone',     [CourseInstanceController::class, 'postponeEnrollment'])->name('instance.postpone');
        Route::post('/enrollments/{id}/remove',       [CourseInstanceController::class, 'removeEnrollment'])->name('instance.remove');
        Route::post('/instance/{id}/preview',         [CourseInstanceController::class, 'previewSchedule'])->name('instance.preview');
        Route::post('/instance/{id}/schedule',        [CourseInstanceController::class, 'storeSchedule'])->name('instance.schedule');
        Route::post('/check-conflicts', [CourseInstanceController::class, 'checkConflicts'])->name('check-conflicts');
        Route::get('/teacher-contract-info', [CourseInstanceController::class, 'getTeacherContractInfo'])->name('teacher.contract-info');
        Route::get('/check-room-availability', [CourseInstanceController::class, 'checkRoomAvailability'])->name('check-room-availability');
        Route::get('/teacher-available-pairs', [CourseInstanceController::class, 'getTeacherAvailablePairs'])->name('teacher.available-pairs');
    });

Route::middleware(['auth', 'permission:enrollment.edit'])
    ->prefix('student-care')
    ->name('student-care.')
    ->group(function () {
        Route::patch('/postponed/{id}/resume', [StudentCareController::class, 'resumePostponement'])->name('postponed.resume');
        Route::patch('/postponed/{id}/expire', [StudentCareController::class, 'expirePostponement'])->name('postponed.expire');

        // Enrollment notes (per student, written by Student Care).
        Route::post('/enrollments/{id}/notes',   [StudentCareController::class, 'addEnrollmentNote'])->name('enrollment.notes.store');
        Route::patch('/enrollment-notes/{id}',   [StudentCareController::class, 'updateEnrollmentNote'])->name('enrollment.notes.update');
        Route::delete('/enrollment-notes/{id}',  [StudentCareController::class, 'deleteEnrollmentNote'])->name('enrollment.notes.destroy');
    });

// ─────────────────────────────────────────────────────────────────
// Students (shared) — Admin, Customer Service, CS Leader, Student Care
// Guarded by enrollment.view (Admin bypasses). The view/layout adapts
// to whoever is logged in, so all roles get the same students screen
// inside their own panel.
// ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'permission:enrollment.view'])
    ->group(function () {
        Route::get('/students',      [AdminStudentController::class, 'index'])->name('students.index');
        Route::get('/students/{id}', [AdminStudentController::class, 'show'])->name('students.show');
        Route::patch('/students/{id}', [AdminStudentController::class, 'update'])->name('students.update');

        // Student phone numbers (multiple per student)
        Route::post('/students/{id}/phones',                    [AdminStudentController::class, 'storePhone'])->name('students.phones.store');
        Route::patch('/students/{id}/phones/{phoneId}/primary', [AdminStudentController::class, 'setPrimaryPhone'])->name('students.phones.primary');
        Route::delete('/students/{id}/phones/{phoneId}',        [AdminStudentController::class, 'deletePhone'])->name('students.phones.destroy');
    });

// ─────────────────────────────────────────────────────────────────
// Admin
// ─────────────────────────────────────────────────────────────────

// Admin: all routes — canDo() returns true for Admin automatically
Route::middleware(['auth', 'permission:hr.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Employees
        Route::get('/employees',               [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create',        [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees',              [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{id}',          [EmployeeController::class, 'show'])->name('employees.show');
        Route::get('/employees/{id}/edit',     [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{id}',          [EmployeeController::class, 'update'])->name('employees.update');
        Route::patch('/employees/{id}/toggle', [EmployeeController::class, 'toggle'])->name('employees.toggle');
        Route::post('/employees/{id}/profile', [EmployeeController::class, 'updateProfile'])->name('employees.update-profile');        
        Route::post('/employees/{id}/assign-contract', [EmployeeController::class, 'assignContract'])->name('employees.assign-contract');
        Route::patch('/employees/{id}/update-availability', [EmployeeController::class, 'updateAvailability'])->name('employees.update-availability');
        Route::patch('/employees/{id}/update-all', [EmployeeController::class, 'updateAll'])->name('employees.update-all');


        // Students — routes moved to the shared `students.*` group below so
        // Customer Service, CS Leader and Student Care can reach the same view.

        //Teacher
        Route::get('/reports',                    [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{id}',               [AdminReportController::class, 'show'])->name('reports.show');
        Route::patch('/reports/{id}/approve',     [AdminReportController::class, 'approve'])->name('reports.approve');
        Route::patch('/reports/{id}/reject',      [AdminReportController::class, 'reject'])->name('reports.reject');
        Route::get('/teachers/{id}',              [\App\Http\Controllers\Admin\TeacherProfileController::class, 'show'])->name('teachers.show');
        
        // Courses
        Route::get('/courses',                 [CourseAdminController::class, 'index'])->name('courses.index');
        Route::get('/courses/create',          [CourseAdminController::class, 'create'])->name('courses.create');
        Route::post('/courses',                [CourseAdminController::class, 'store'])->name('courses.store');
        Route::get('/courses/{id}/edit',       [CourseAdminController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{id}',            [CourseAdminController::class, 'update'])->name('courses.update');
        Route::patch('/courses/{id}/archive',  [CourseAdminController::class, 'archive'])->name('courses.archive');
        Route::get('/course-instances',            [AdminCourseInstanceController::class, 'index'])->name('course-instances.index');
        Route::get('/course-instances/{id}',       [AdminCourseInstanceController::class, 'show'])->name('course-instances.show');
        Route::patch('/course-instances/{id}/cancel', [AdminCourseInstanceController::class, 'cancel'])->name('course-instances.cancel');
        Route::get('/attendance-live',             [AttendanceController::class, 'liveStatus'])->name('attendance.live');
        Route::get('/attendance/{session}',        [AttendanceController::class, 'adminShow'])->name('attendance.show');
        Route::post('/attendance/{session}',       [AttendanceController::class, 'adminStore'])->name('attendance.store');

        //English Levels
        Route::get('/english-levels',          [EnglishLevelController::class, 'index'])->name('english-levels.index');
        Route::post('/english-levels',         [EnglishLevelController::class, 'store'])->name('english-levels.store');
        Route::put('/english-levels/{id}',     [EnglishLevelController::class, 'update'])->name('english-levels.update');
        Route::delete('/english-levels/{id}',  [EnglishLevelController::class, 'destroy'])->name('english-levels.destroy');

        // Materials
        Route::get('/materials/levels/{courseId}',   [MaterialController::class, 'getLevels'])->name('materials.levels');
        Route::get('/materials/sublevels/{levelId}', [MaterialController::class, 'getSublevels'])->name('materials.sublevels');
        Route::post('/materials/assign',             [MaterialController::class, 'assign'])->name('materials.assign');
        Route::delete('/materials/unassign/{id}',    [MaterialController::class, 'unassign'])->name('materials.unassign');
        Route::get('/materials',               [MaterialController::class, 'index'])->name('materials.index');
        Route::post('/materials',              [MaterialController::class, 'store'])->name('materials.store');
        Route::put('/materials/{id}',          [MaterialController::class, 'update'])->name('materials.update');
        Route::patch('/materials/{id}/toggle', [MaterialController::class, 'toggle'])->name('materials.toggle');

        //Test Fees
        Route::get('/test-fees',           [TestFeeAdminController::class, 'index'])->name('test-fees.index');
        Route::post('/test-fees',          [TestFeeAdminController::class, 'store'])->name('test-fees.store');
        Route::patch('/test-fees/{id}',    [TestFeeAdminController::class, 'update'])->name('test-fees.update');
        Route::delete('/test-fees/{id}',   [TestFeeAdminController::class, 'destroy'])->name('test-fees.destroy');

        Route::get('/certificates',           [CertificateAdminController::class, 'index'])->name('certificates.index');
        Route::post('/certificates',          [CertificateAdminController::class, 'store'])->name('certificates.store');
        Route::patch('/certificates/{id}',    [CertificateAdminController::class, 'update'])->name('certificates.update');
        Route::delete('/certificates/{id}',   [CertificateAdminController::class, 'destroy'])->name('certificates.destroy');
        
        // Patches
        Route::get('/patches',                      [PatchAdminController::class, 'index'])->name('patches.index');
        Route::post('/patches',                     [PatchAdminController::class, 'store'])->name('patches.store');
        Route::patch('/patches/{id}/status',        [PatchAdminController::class, 'updateStatus'])->name('patches.status');
        Route::put('/patches/{id}',                 [PatchAdminController::class, 'update'])->name('patches.update');
        Route::delete('/patches/{id}',              [PatchAdminController::class, 'destroy'])->name('patches.destroy');
        Route::post('/patches/time-slots',          [PatchAdminController::class, 'storeTimeSlot'])->name('patches.timeslots.store');
        Route::patch('/patches/time-slots/{id}',    [PatchAdminController::class, 'toggleTimeSlot'])->name('patches.timeslots.toggle');
        Route::post('/patches/break-slots',         [PatchAdminController::class, 'storeBreakSlot'])->name('patches.breakslots.store');
        Route::patch('/patches/break-slots/{id}',   [PatchAdminController::class, 'toggleBreakSlot'])->name('patches.breakslots.toggle');
        Route::patch('/patches/{id}/extend',        [PatchAdminController::class, 'extendDate'])->name('patches.extend');
        
        //Time slots and break slots
        Route::get('/slots', [PatchAdminController::class, 'slotsIndex'])->name('slots.index');
        Route::put('/patches/time-slots/{id}',  [PatchAdminController::class, 'updateTimeSlot'])->name('patches.timeslots.update');
        Route::put('/patches/break-slots/{id}', [PatchAdminController::class, 'updateBreakSlot'])->name('patches.breakslots.update');
        
        //Rooms
        Route::get('/rooms',               [RoomController::class, 'index'])->name('rooms.index');
        Route::post('/rooms',              [RoomController::class, 'store'])->name('rooms.store');
        Route::put('/rooms/{id}',          [RoomController::class, 'update'])->name('rooms.update');
        Route::patch('/rooms/{id}/toggle', [RoomController::class, 'toggle'])->name('rooms.toggle');
        Route::delete('/rooms/{id}',       [RoomController::class, 'destroy'])->name('rooms.destroy');

        // Contract Types
        Route::get('/contract-types',              [ContractTypeAdminController::class, 'index'])->name('contract-types.index');
        Route::post('/contract-types',             [ContractTypeAdminController::class, 'store'])->name('contract-types.store');
        Route::put('/contract-types/{id}',         [ContractTypeAdminController::class, 'update'])->name('contract-types.update');
        Route::patch('/contract-types/{id}/toggle',[ContractTypeAdminController::class, 'toggle'])->name('contract-types.toggle');

        // Payment Policy
        Route::get('/payment-policy',              [PaymentPolicyController::class, 'index'])->name('payment-policy.index');
        Route::post('/payment-plans',              [PaymentPolicyController::class, 'storePlan'])->name('payment-plans.store');
        Route::put('/payment-plans/{id}',          [PaymentPolicyController::class, 'updatePlan'])->name('payment-plans.update');
        Route::patch('/payment-plans/{id}/toggle', [PaymentPolicyController::class, 'togglePlan'])->name('payment-plans.toggle');

        // Installments
        Route::get('/installments',                    [InstallmentApprovalController::class, 'index'])->name('installments.index');
        Route::patch('/installments/{id}/approve',     [InstallmentApprovalController::class, 'approve'])->name('installments.approve');
        Route::patch('/installments/{id}/reject',      [InstallmentApprovalController::class, 'reject'])->name('installments.reject');
        Route::get('/installments/check/{enrollmentId}', [InstallmentApprovalController::class, 'checkStatus'])->name('installments.check-status');

        // Outstanding
        Route::get('/outstanding',                     [OutstandingAdminController::class, 'index'])->name('outstanding.index');
        Route::patch('/outstanding/{id}/override',     [OutstandingAdminController::class, 'override'])->name('outstanding.override');

        // Offers
        Route::get('/offers',                  [OffersController::class, 'index'])->name('offers.index');
        Route::post('/offers',                 [OffersController::class, 'store'])->name('offers.store');
        Route::put('/offers/{id}',             [OffersController::class, 'update'])->name('offers.update');
        Route::patch('/offers/{id}/toggle',    [OffersController::class, 'toggle'])->name('offers.toggle');

        // Level Packages
        Route::get('/packages',               [LevelPackageController::class, 'index'])->name('packages.index');
        Route::post('/packages',              [LevelPackageController::class, 'store'])->name('packages.store');
        Route::put('/packages/{id}',          [LevelPackageController::class, 'update'])->name('packages.update');
        Route::patch('/packages/{id}/toggle', [LevelPackageController::class, 'toggle'])->name('packages.toggle');
        Route::delete('/packages/{id}',       [LevelPackageController::class, 'destroy'])->name('packages.destroy');

        //Bundles
        Route::get('/bundles',               [PrivateBundleController::class, 'index'])->name('bundles.index');
        Route::post('/bundles',              [PrivateBundleController::class, 'store'])->name('bundles.store');
        Route::put('/bundles/{id}',          [PrivateBundleController::class, 'update'])->name('bundles.update');
        Route::patch('/bundles/{id}/toggle', [PrivateBundleController::class, 'toggle'])->name('bundles.toggle');
        Route::delete('/bundles/{id}',       [PrivateBundleController::class, 'destroy'])->name('bundles.destroy');

        //Refund
        Route::get('/refunds',                [AdminRefundController::class, 'index'])->name('refunds.index');
        Route::patch('/refunds/{id}/approve', [AdminRefundController::class, 'approve'])->name('refunds.approve');
        Route::patch('/refunds/{id}/reject',  [AdminRefundController::class, 'reject'])->name('refunds.reject');

        //Postponed
        Route::get('/postponed', [\App\Http\Controllers\Admin\AdminPostponementController::class, 'index'])->name('postponed.index');
        Route::patch('/postponed/{id}/resume', [\App\Http\Controllers\Admin\AdminPostponementController::class, 'resume'])->name('postponed.resume');
        Route::patch('/postponed/{id}/expire', [\App\Http\Controllers\Admin\AdminPostponementController::class, 'expire'])->name('postponed.expire');
        Route::patch('/postponed/{id}/extend', [\App\Http\Controllers\Admin\AdminPostponementController::class, 'extend'])->name('postponed.extend');
        Route::patch('/postponed/{id}/force-cancel', [\App\Http\Controllers\Admin\AdminPostponementController::class, 'forceCancel'])->name('postponed.force-cancel');

        //Sales Tables
        Route::get('/sales', [AdminSalesController::class, 'index'])->name('sales.index');
        Route::get('/sales/cs-revenue', [AdminSalesController::class, 'csRevenue'])->name('sales.cs-revenue');

        //Manual Transaction
        Route::get('/manual-transactions',  [\App\Http\Controllers\Admin\ManualTransactionController::class, 'index'])->name('manual-transactions.index');
        Route::post('/manual-transactions', [\App\Http\Controllers\Admin\ManualTransactionController::class, 'store'])->name('manual-transactions.store');

        // Audit
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');

        //Branches
        Route::get('/branches',                [BranchAdminController::class, 'index'])->name('branches.index');
        Route::post('/branches',               [BranchAdminController::class, 'store'])->name('branches.store');
        Route::put('/branches/{id}',           [BranchAdminController::class, 'update'])->name('branches.update');
        Route::patch('/branches/{id}/toggle',  [BranchAdminController::class, 'toggle'])->name('branches.toggle');
        Route::delete('/branches/{id}',        [BranchAdminController::class, 'destroy'])->name('branches.destroy');
    });

// ─────────────────────────────────────────────────────────────────
// Teacher
// ─────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'permission:academic.view'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
        Route::get('/schedule',  [TeacherController::class, 'schedule'])->name('schedule');
        Route::get('/courses',   [TeacherController::class, 'courses'])->name('courses');
        Route::get('/courses/{id}', [TeacherController::class, 'courseShow'])->name('courses.show');
        Route::get('/attendance-live', [AttendanceController::class, 'liveStatus'])->name('attendance.live');

        Route::get('/attendance/{sessionId}',          [TeacherAttendanceController::class, 'show'])->name('attendance.show');

        Route::get('/reports',            [TeacherReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/create',     [TeacherReportController::class, 'create'])->name('reports.create');
        Route::post('/reports',           [TeacherReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/{id}/edit',  [TeacherReportController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{id}',       [TeacherReportController::class, 'update'])->name('reports.update');
        Route::patch('/reports/{id}/sent',[TeacherReportController::class, 'markSent'])->name('reports.mark-sent');
        Route::get('/reports/{id}/show', [TeacherReportController::class, 'show'])->name('reports.show');

        Route::get('/pending-approvals', [TeacherController::class, 'pendingApprovals'])->name('pending-approvals');
        Route::patch('/course-instances/{id}/approve', [TeacherController::class, 'approveInstance'])->name('instance.approve');
        Route::patch('/course-instances/{id}/reject',  [TeacherController::class, 'rejectInstance'])->name('instance.reject');
    });

Route::middleware(['auth', 'permission:attendance.create'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::post('/attendance/{sessionId}', [TeacherAttendanceController::class, 'store'])->name('attendance.store');
    });

// NOTE: report create/store/edit/update routes live in the permission:academic.view
// group above (which every Teacher has). A second group here previously
// re-declared the same names under permission:reports.create — but its
// 'reports.create' used a /create/{instanceId} signature the controller never
// reads (it reads ?enrollment_id=), and since the later declaration wins for
// route() generation, it broke the report-create link. The redundant group has
// been removed; the working definitions above are the single source of truth.

// ─────────────────────────────────────────────────────────────────
// Notifications
// ─────────────────────────────────────────────────────────────────
Route::post('/notifications/mark-all-read', function() {
    $employee = \App\Models\HR\Employee::where('user_id', auth()->id())->first();
    if ($employee) {
        \DB::table('user_notification')
            ->where('employee_id', $employee->employee_id)
            ->update(['is_read' => true]);
    }
    return back();
})->middleware('auth');

Route::post('/notifications/{id}/read', function($id) {
    $employee = \App\Models\HR\Employee::where('user_id', auth()->id())->first();
    if ($employee) {
        \DB::table('user_notification')
            ->where('user_notification_id', $id)
            ->where('employee_id', $employee->employee_id)
            ->update(['is_read' => true]);
    }
    return response()->json(['ok' => true]);
})->middleware('auth');

// ─────────────────────────────────────────────────────────────────
// Private Hours and Packages Tracking for admin, SC, and CS
// ─────────────────────────────────────────────────────────────────
Route::get('/private-hours', [\App\Http\Controllers\PrivateHoursController::class, 'index'])
    ->middleware(['auth', 'permission:enrollment.view'])
    ->name('private-hours.index');
Route::post('/students/enrollments/{enrollmentId}/buy-material', [AdminStudentController::class, 'buyMaterial'])
    ->middleware(['auth', 'permission:enrollment.create'])
    ->name('students.buy-material');
Route::post('/private-hours/{enrollmentId}/charge-bundle', [\App\Http\Controllers\PrivateHoursController::class, 'chargeBundle'])
    ->middleware(['auth', 'permission:enrollment.create'])
    ->name('private-hours.charge-bundle');
Route::post('/private-hours/{enrollmentId}/waiting-list', [\App\Http\Controllers\PrivateHoursController::class, 'sendToWaitingList'])
    ->middleware(['auth', 'permission:enrollment.create'])
    ->name('private-hours.waiting-list');
Route::get('/packages-tracking', [\App\Http\Controllers\PackagesController::class, 'index'])
    ->middleware(['auth', 'permission:enrollment.view'])
    ->name('packages-tracking.index');
// ────────────────────────────────────────────────────────────────
require __DIR__ . '/auth.php';