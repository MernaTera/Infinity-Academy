<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use App\Models\Auth\User;
use App\Models\Auth\Role;
use App\Models\Core\Branch;
use App\Models\HR\Teacher;
use App\Models\Academic\EnglishLevel;
use App\Models\Finance\RevenueSplit;
use App\Models\Enrollment\CsTarget;
use App\Models\Academic\Patch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\AuditService;

class EmployeeController extends Controller
{
    /*
    |------------------------------------------------------------------
    | Employee List
    |------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $roleFilter   = $request->query('role');
        $statusFilter = $request->query('status');

        $employees = Employee::with(['user.role', 'teacher'])
            ->notDeleted()
            ->when($statusFilter, fn($q) =>
                $q->where('status', $statusFilter))
            ->when($roleFilter, fn($q) =>
                $q->whereHas('user.role', fn($q2) =>
                    $roleFilter === 'Customer Service'
                        ? $q2->whereIn('role_name', ['Customer Service', 'CS Leader'])
                        : $q2->where('role_name', $roleFilter)))
            ->latest()
            ->paginate(20);

        $roles = Role::where('role_name', '!=', 'Admin')->get();

        $stats = [
            'total'    => Employee::notDeleted()->count(),
            'active'   => Employee::where('status', 'Active')->count(),
            'inactive' => Employee::where('status', 'Inactive')->count(),
            'cs'       => Employee::notDeleted()->whereHas('user.role', fn($q) => $q->whereIn('role_name', ['Customer Service', 'CS Leader']))->count(),
            'teachers' => Employee::notDeleted()->whereHas('user.role', fn($q) => $q->where('role_name', 'Teacher'))->count(),
            'sc'       => Employee::notDeleted()->whereHas('user.role', fn($q) => $q->where('role_name', 'Student Care'))->count(),
            'admin'    => Employee::notDeleted()->whereHas('user.role', fn($q) => $q->where('role_name', 'Admin'))->count(),

        ];

        return view('admin.employees.index', compact('employees', 'roles', 'stats', 'roleFilter', 'statusFilter'));
    }

    /*
    |------------------------------------------------------------------
    | Create Form
    |------------------------------------------------------------------
    */
    public function create()
    {
        $roles         = Role::where('role_name', '!=', 'Student')->get();
        $branches      = Branch::where('is_active', true)->orderBy('name')->get();
        $englishLevels = EnglishLevel::all();
        $patches       = Patch::whereIn('status', ['Active', 'Upcoming'])->get();
        $contractTypes = \App\Models\HR\ContractType::where('is_active', true)->get();
        $timeSlots     = \App\Models\Academic\TimeSlot::where('is_active', true)->orderBy('start_time')->get(); 

        return view('admin.employees.create', compact(
            'roles', 'branches', 'englishLevels', 'patches', 'contractTypes', 'timeSlots'
        ));
    }

    /*
    |------------------------------------------------------------------
    | Store
    |------------------------------------------------------------------
    */
public function store(Request $request)
    {
        $request->merge(['email' => \App\Support\StaffEmail::local($request->input('email'))]);

        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => \App\Support\StaffEmail::rules(),
            'password'         => 'required|min:8',
            'role_id'          => 'required|exists:role,role_id',
            'branch_id'        => 'required|exists:branch,branch_id,is_active,1',
            'salary'           => 'nullable|numeric|min:0',
            'work_start_time'  => 'nullable|date_format:H:i',
            'work_end_time'    => 'nullable|date_format:H:i',
            'english_level_id' => 'nullable|exists:english_level,english_level_id',
            'contract_type_id' => 'nullable|exists:contract_type,contract_type_id',
            'max_sessions'     => 'nullable|integer|min:1',
            'patch_id'         => 'nullable|exists:patch,patch_id',
            'availability'     => 'nullable|array',
            'availability.*'   => 'string',
            'target_amount'    => 'nullable|numeric|min:0',
        ], \App\Support\StaffEmail::messages());

        DB::transaction(function () use ($request) {

            $user = User::create([
                'name'      => $request->name,
                'email'     => \App\Support\StaffEmail::compose($request->email),
                'password'  => Hash::make($request->password),
                'role_id'   => $request->role_id,
                'is_active' => true,
            ]);

            $employee = Employee::create([
                'full_name' => $request->name,
                'user_id'   => $user->id,
                'branch_id' => $request->branch_id,
                'salary'    => $request->salary,
                'work_start_time' => in_array(Role::find($request->role_id)?->role_name, ['Customer Service', 'CS Leader', 'Student Care'])
                    ? $request->work_start_time : null,
                'work_end_time'   => in_array(Role::find($request->role_id)?->role_name, ['Customer Service', 'CS Leader', 'Student Care'])
                    ? $request->work_end_time : null,
                'status'    => 'Active',
                'hired_at'  => now(),
            ]);

            $adminId = Employee::where('user_id', auth()->id())->value('employee_id');
            $role    = Role::find($request->role_id);

            if ($role?->role_name === 'Teacher' && $request->english_level_id) {

                $teacher = Teacher::create([
                    'employee_id'      => $employee->employee_id,
                    'english_level_id' => $request->english_level_id,
                    'is_active'        => true,
                ]);

                if ($request->contract_type_id && $request->patch_id) {
                    \App\Models\HR\TeacherContract::create([
                        'teacher_id'          => $teacher->teacher_id,
                        'patch_id'            => $request->patch_id,
                        'contract_type_id'    => $request->contract_type_id,
                        'is_active'           => true,
                        'created_by_admin_id' => $adminId,
                    ]);
                }

                if ($request->filled('availability')) {
                    foreach ($request->availability as $item) {
                        [$slotId, $day] = explode(':', $item);
                        \App\Models\HR\TeacherAvailability::create([
                            'teacher_id'   => $teacher->teacher_id,
                            'time_slot_id' => (int) $slotId,
                            'day_of_week'  => $day,
                        ]);
                    }
                }
            }
            if (in_array($role?->role_name, ['Customer Service', 'CS Leader']) && $request->filled('target_amount')) {
                CsTarget::setStanding($employee->employee_id, $request->target_amount, $adminId);
            }
        });

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show($id)
    {
        $employee = Employee::with([
            'user.role',
            'branch',
            'teacher.englishLevel',
            'teacher.contractTypes.patch',
            'teacher.availability.timeSlot',
        ])->findOrFail($id);

        $currentPatch = Patch::active()->latest('start_date')->first();
        $roleName     = $employee->user?->role?->role_name;
        $timeSlots = \App\Models\Academic\TimeSlot::where('is_active', true)
            ->orderBy('start_time')->get();
        $pairLabels = ['sat_tue'=>'Sat & Tue','sun_wed'=>'Sun & Wed','mon_thu'=>'Mon & Thu'];
        $csData = null;
        if (in_array($roleName, ['Customer Service', 'CS Leader'])) {
            $currentMonth = now()->format('Y-m');

            $targetAmount = CsTarget::amountFor($employee->employee_id);

            $achieved = RevenueSplit::where('employee_id', $employee->employee_id)
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount_allocated');

            $leads = \App\Models\Leads\Lead::where('owner_cs_id', $employee->employee_id);

            $csData = [
                'target'        => $targetAmount,
                'target_id'     => null,
                'current_month' => $currentMonth,
                'achieved'      => $achieved,
                'registrations' => \App\Models\Enrollment\Enrollment::where('created_by_cs_id', $employee->employee_id)
                    ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
                'total_leads'   => (clone $leads)->count(),
                'active_leads'  => (clone $leads)->whereIn('status', ['Waiting','Call_Again'])->count(),
            ];
        }

        $teacherData = null;
        if ($roleName === 'Teacher' && $employee->teacher) {
            $teacherData = [
                'active_courses'  => \App\Models\Academic\CourseInstance::where('teacher_id', $employee->teacher->teacher_id)
                    ->where('status', 'Active')->count(),
                'upcoming_courses' => \App\Models\Academic\CourseInstance::where('teacher_id', $employee->teacher->teacher_id)
                    ->where('status', 'Upcoming')->count(),
                'total_students'  => \App\Models\Enrollment\Enrollment::whereHas('courseInstance', fn($q) =>
                    $q->where('teacher_id', $employee->teacher->teacher_id)
                    ->whereIn('status', ['Active','Upcoming'])
                )->whereIn('status', ['Active','Restricted'])->count(),
                'contract' => ($currentPatch
                        ? \App\Models\HR\TeacherContract::standingFor($employee->teacher->teacher_id, $currentPatch->patch_id)
                        : null)
                    ?? $employee->teacher->contractTypes
                        ->where('is_active', true)
                        ->sortByDesc(fn($c) => optional($c->patch)->start_date)
                        ->first(),
                'assigned_courses' => \App\Models\Academic\CourseInstance::with([
                    'courseTemplate', 'patch', 'instanceSchedules.timeSlot',
                ])
                ->where('teacher_id', $employee->teacher->teacher_id)
                ->whereIn('status', ['Active', 'Upcoming', 'Pending_Approval'])
                ->orderByRaw("FIELD(status, 'Active', 'Upcoming', 'Pending_Approval')")
                ->get(),
            ];
        }

        return view('admin.employees.show', compact(
            'employee', 'roleName', 'csData', 'teacherData', 'currentPatch', 'timeSlots', 'pairLabels'
        ));
    }

    public function assignContract(Request $request, $id)
    {
        if ($blocked = $this->deletedGuard($id)) {
            return $blocked;
        }

        $request->validate([
            'contract_type_id' => 'required|exists:contract_type,contract_type_id',
            'patch_id'         => 'required|exists:patch,patch_id',
        ]);

        $employee = Employee::findOrFail($id);
        $teacher  = \App\Models\HR\Teacher::where('employee_id', $employee->employee_id)->firstOrFail();
        $adminId  = Employee::where('user_id', auth()->id())->value('employee_id');

        \App\Models\HR\TeacherContract::updateOrCreate(
            [
                'teacher_id' => $teacher->teacher_id,
                'patch_id'   => $request->patch_id,
            ],
            [
                'contract_type_id'    => $request->contract_type_id,
                'is_active'           => true,
                'created_by_admin_id' => $adminId,
            ]
        );

        return back()->with('success', 'Contract assigned successfully.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return redirect()->route('admin.employees.show', $employee->employee_id);
    }


    public function update(Request $request, $id)
    {
        if ($blocked = $this->deletedGuard($id)) {
            return $blocked;
        }

        $employee = Employee::with('user')->findOrFail($id);

        if ($request->status === 'Inactive' && $employee->status === 'Active') {
            $blocked = $this->activeCoursesBlockMessage($employee);
            if ($blocked) {
                return back()->withErrors(['status' => $blocked])->with('error', $blocked);
            }
        }

        if($request->salary != $employee->salary){
            AuditService::updated('employee', $employee->employee_id, 'salary', $employee->salary, $request->salary);
        }
        if($request->branch_id != $employee->branch_id){
            AuditService::updated('employee', $employee->employee_id, 'branch_id', $employee->branch_id, $request->branch_id);
        }
        if($request->status != $employee->status){
            AuditService::updated('employee', $employee->employee_id, 'status', $employee->status, $request->status);
        }
        $request->validate([
            'salary'    => 'nullable|numeric|min:0',
            'branch_id' => ['required', \Illuminate\Validation\Rule::exists('branch', 'branch_id')->where(fn($q) => $q->where('is_active', true)->orWhere('branch_id', $employee->branch_id))],
            'status'    => 'required|in:Active,Inactive',
        ]);

        $employee->update([
            'salary'    => $request->salary,
            'branch_id' => $request->branch_id,
            'status'    => $request->status,
        ]);

        $this->applyCsLeaderToggle($request, $employee);

        if ($request->filled('new_password')) {
            $request->validate(['new_password' => 'min:8']);
            $employee->user->update(['password' => Hash::make($request->new_password)]);
        }

        return back()->with('success', 'Employee updated successfully.');
    }


    public function toggle($id)
    {
        $employee  = Employee::with('user')->findOrFail($id);
        if ($employee->status === 'Deleted') {
            return back()->with('error', 'This employee was deleted.');
        }
        $newStatus = $employee->status === 'Active' ? 'Inactive' : 'Active';

        if ($newStatus === 'Inactive') {
            $blocked = $this->activeCoursesBlockMessage($employee);
            if ($blocked) {
                return back()->withErrors(['status' => $blocked])->with('error', $blocked);
            }
        }
        $user      = $employee->user;

        AuditService::updated('employee', $employee->employee_id, 'status', $employee->status, $newStatus);

        $employee->update(['status' => $newStatus]);

        if ($user) {
            $user->update(['is_active' => $newStatus === 'Active']);

            if ($newStatus === 'Inactive') {
                \DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->delete();
            }
        }

        return back()->with('success', "Employee {$newStatus} successfully.");
    }

    public function updateProfile(Request $request, $id)
    {
        if ($blocked = $this->deletedGuard($id)) {
            return $blocked;
        }

        $request->validate([
            'full_name'     => 'required|string|max:255',
            'english_level_id' => 'nullable|exists:english_level,english_level_id',
            'salary'        => 'nullable|numeric|min:0',
            'target_amount' => 'nullable|numeric|min:0',
            'target_month'  => 'nullable|string',
        ]);

        $employee = Employee::with(['user', 'teacher'])->findOrFail($id);

        $employee->update([
            'full_name' => $request->full_name,
            'salary'    => $request->salary,
        ]);
        if ($request->filled('english_level_id') && $employee->teacher) {
            $employee->teacher->update(['english_level_id' => $request->english_level_id]);
        }
        $employee->user->update(['name' => $request->full_name]);

        if ($request->filled('new_password')) {
            \DB::table('users')
                ->where('id', $employee->user_id)
                ->update(['password' => \Hash::make($request->new_password)]);
        }

        if ($request->filled('target_amount')) {
            $adminEmployee = Employee::where('user_id', auth()->id())->first();
            CsTarget::setStanding($employee->employee_id, $request->target_amount, $adminEmployee?->employee_id);
        }

        return back()->with('success', 'Employee updated successfully.');
    }

    public function updateAvailability(Request $request, $id)
    {
        if ($blocked = $this->deletedGuard($id)) {
            return $blocked;
        }

        $employee = Employee::findOrFail($id);
        $teacher  = \App\Models\HR\Teacher::where('employee_id', $employee->employee_id)->firstOrFail();

        \App\Models\HR\TeacherAvailability::where('teacher_id', $teacher->teacher_id)->delete();

        foreach ($request->input('availability', []) as $item) {
            [$slotId, $day] = explode(':', $item);
            \App\Models\HR\TeacherAvailability::create([
                'teacher_id'   => $teacher->teacher_id,
                'time_slot_id' => (int) $slotId,
                'day_of_week'  => $day,
            ]);
        }

        return back()->with('success', 'Availability updated successfully.');
    }

    public function updateAll(Request $request, $id)
    {
        $employee = Employee::with(['user','teacher'])->findOrFail($id);
        if ($employee->status === 'Deleted') {
            return back()->with('error', 'This employee was deleted.');
        }

        $request->merge(['email' => \App\Support\StaffEmail::local($request->input('email'))]);

        $request->validate([
            'email'            => $employee->user ? \App\Support\StaffEmail::rules($employee->user_id) : 'nullable',
            'full_name'        => 'required|string|max:255',
            'salary'           => 'nullable|numeric|min:0',
            'work_start_time'  => 'nullable|date_format:H:i',
            'work_end_time'    => 'nullable|date_format:H:i',
            'english_level_id' => 'nullable|exists:english_level,english_level_id',
            'contract_type_id' => 'nullable|exists:contract_type,contract_type_id',
            'patch_id'         => 'nullable|exists:patch,patch_id',
            'target_amount'    => 'nullable|numeric|min:0',
            'target_month'     => 'nullable|string',
        ], \App\Support\StaffEmail::messages());

        if ($request->role_name === 'Teacher' && ($request->filled('contract_type_id') xor $request->filled('patch_id'))) {
            return back()->withInput($request->except('new_password'))
                ->with('error', 'To change the contract, choose both the contract type and the patch.');
        }

        $adminId  = Employee::where('user_id', auth()->id())->value('employee_id');

        $employee->update(['full_name' => $request->full_name, 'salary' => $request->salary]);

        $newEmail = \App\Support\StaffEmail::compose($request->email);
        if ($employee->user && $request->filled('email') && $employee->user->email !== $newEmail) {
            AuditService::updated('users', $employee->user->id, 'email', $employee->user->email, $newEmail);
            $employee->user->update(['email' => $newEmail]);
        }
        if (in_array($request->role_name, ['Customer Service', 'CS Leader', 'Student Care'])) {
            $employee->update([
                'work_start_time' => $request->work_start_time ?: null,
                'work_end_time'   => $request->work_end_time ?: null,
            ]);
        }
        $employee->user->update(['name' => $request->full_name]);
        if ($request->filled('new_password')) {
            $employee->user->update(['password' => \Hash::make($request->new_password)]);
        }

        $this->applyCsLeaderToggle($request, $employee);

        if ($request->role_name === 'Teacher' && $employee->teacher) {
            if ($request->filled('english_level_id')) {
                $employee->teacher->update(['english_level_id' => $request->english_level_id]);
            }
            if ($request->filled('contract_type_id') && $request->filled('patch_id')) {
                $existingContract = \App\Models\HR\TeacherContract::where('teacher_id', $employee->teacher->teacher_id)
                    ->where('patch_id', $request->patch_id)->first();
                $oldType = $existingContract?->contract_type_id;

                \App\Models\HR\TeacherContract::updateOrCreate(
                    ['teacher_id' => $employee->teacher->teacher_id, 'patch_id' => $request->patch_id],
                    ['contract_type_id' => $request->contract_type_id, 'is_active' => true, 'created_by_admin_id' => $adminId]
                );

                if ((int) $oldType !== (int) $request->contract_type_id) {
                    AuditService::updated('teacher_contract', $employee->teacher->teacher_id, 'contract_type_id (patch ' . $request->patch_id . ')', $oldType, $request->contract_type_id);
                }
            }
            \App\Models\HR\TeacherAvailability::where('teacher_id', $employee->teacher->teacher_id)->delete();
            foreach ($request->input('availability', []) as $item) {
                [$slotId, $day] = explode(':', $item);
                \App\Models\HR\TeacherAvailability::create([
                    'teacher_id'   => $employee->teacher->teacher_id,
                    'time_slot_id' => (int) $slotId,
                    'day_of_week'  => $day,
                ]);
            }
        }

        if (($request->role_name === 'Customer Service' || $request->role_name === 'CS Leader') && $request->filled('target_amount')) {
            \App\Models\Enrollment\CsTarget::setStanding($employee->employee_id, $request->target_amount, $adminId);
        }

        return back()->with('success', 'Employee updated successfully.');
    }

    private function applyCsLeaderToggle(Request $request, Employee $employee): void
    {
        $currentRole = $employee->user?->role?->role_name;

        if (!$employee->user || !in_array($currentRole, ['Customer Service', 'CS Leader'], true)) {
            return;
        }

        $targetRoleName = $request->boolean('is_cs_leader') ? 'CS Leader' : 'Customer Service';

        if ($targetRoleName !== $currentRole) {
            $targetRole = Role::where('role_name', $targetRoleName)->first();
            if ($targetRole) {
                AuditService::updated('employee', $employee->employee_id, 'role', $currentRole, $targetRoleName);
                $employee->user->update(['role_id' => $targetRole->role_id]);
            }
        }
    }

    public function deleteCheck($id)
    {
        $employee = Employee::with(['user.role', 'branch'])->findOrFail($id);

        return response()->json(app(\App\Services\EmployeeDeletionService::class)->impact($employee, auth()->id()));
    }

    public function destroy($id)
    {
        $employee = Employee::with(['user.role', 'branch'])->findOrFail($id);

        try {
            app(\App\Services\EmployeeDeletionService::class)->archive($employee, auth()->id());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.employees.index')->with('success', "{$employee->full_name} was deleted.");
    }

    private function deletedGuard($id): ?\Illuminate\Http\RedirectResponse
    {
        return Employee::whereKey($id)->where('status', 'Deleted')->exists()
            ? back()->with('error', 'This employee was deleted.')
            : null;
    }

    private function activeCoursesBlockMessage(Employee $employee): ?string
    {
        $teacher = Teacher::where('employee_id', $employee->employee_id)->first();
        if (!$teacher) {
            return null;
        }

        $count = \App\Models\Academic\CourseInstance::withoutGlobalScope('branch')
            ->where('teacher_id', $teacher->teacher_id)
            ->whereIn('status', ['Active', 'Upcoming', 'Pending_Approval'])
            ->count();

        if ($count === 0) {
            return null;
        }

        return "This teacher has {$count} active/upcoming course" . ($count > 1 ? 's' : '')
            . '. Please reassign ' . ($count > 1 ? 'them' : 'it') . ' to another teacher and try again.';
    }
}
