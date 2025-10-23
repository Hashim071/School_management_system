<?php

use App\Models\ManageClass;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Staff\TeacherController;
use App\Http\Controllers\Class\ScheduleController;
use App\Http\Controllers\Exams\ExamListController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Cards\StaffCardController;
use App\Http\Controllers\Exams\MarkSheetController;
use App\Http\Controllers\Staff\StaffListController;
use App\Http\Controllers\Subject\SubjectController;
use App\Http\Controllers\Accounts\FeetypeController;
use App\Http\Controllers\Class\AssignmentController;
use App\Http\Controllers\Class\SubmissionController;
use App\Http\Controllers\Exams\MarksEntryController;
use App\Http\Controllers\Staff\AccountantController;
use App\Http\Controllers\Accounts\DiscountController;
use App\Http\Controllers\Cards\StudentCardController;
use App\Http\Controllers\Class\ManageClassController;
use App\Http\Controllers\Exams\ExamScheduleController;
use App\Http\Controllers\Class\ManageSectionController;
use App\Http\Controllers\Payroll\SalaryGradeController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Class\StudentScheduleController;
use App\Http\Controllers\ManageLeave\LeaveTypeController;
use App\Http\Controllers\Payroll\SalaryPaymentController;
use App\Http\Controllers\Students\AdmitStudentController;
use App\Http\Controllers\Accounts\FeeCollectionController;
use App\Http\Controllers\Cards\StudentAdmitCardController;
use App\Http\Controllers\Class\AllTeacherScheduleController;
use App\Http\Controllers\ManageLeave\StudentLeaveController;
use App\Http\Controllers\ManageLeave\TeacherLeaveController;
use App\Http\Controllers\Students\AcademicSessionController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Students\StudentDashboardController;
use App\Http\Controllers\Accountant\Academic\SessionController;
use App\Http\Controllers\ClassRoutine\TeacherRoutineController;
use App\Http\Controllers\ManageLeave\LeaveApplicationController;
use App\Http\Controllers\Teacher\Class\TeacherScheduleController;
use App\Http\Controllers\Teacher\Exams\TeacherExamListController;
use App\Http\Controllers\Accountant\AccountantDashboardController;
use App\Http\Controllers\Teacher\Subject\TeacherSubjectController;
use App\Http\Controllers\DailyAttendance\StaffAttendanceController;
use App\Http\Controllers\Teacher\Class\TeacherAssignmentController;
use App\Http\Controllers\Teacher\Class\TeacherSubmissionController;
use App\Http\Controllers\AdmitStudent\Class\AllAssignmentController;
use App\Http\Controllers\AdmitStudent\Class\AllSubmissionController;
use App\Http\Controllers\Teacher\Class\TeacherManageClassController;
use App\Http\Controllers\DailyAttendance\StudentAttendanceController;
use App\Http\Controllers\DailyAttendance\TeacherAttendanceController;
use App\Http\Controllers\Teacher\Exams\TeacherExamScheduleController;
use App\Http\Controllers\AdmitStudent\AdmitStudentDashboardController;
use App\Http\Controllers\Teacher\Class\TeacherManageSectionController;
use App\Http\Controllers\AdmitStudent\Subject\StudentSubjectController;
use App\Http\Controllers\ManageLeave\StudentLeaveApplicationController;
use App\Http\Controllers\ManageLeave\TeacherLeaveApplicationController;
use App\Http\Controllers\Teacher\Students\TeacherAdmitStudentController;
use App\Http\Controllers\Accountant\Accounts\AccountantFeetypeController;
use App\Http\Controllers\AdmitStudent\Class\StudentManageClassController;
use App\Http\Controllers\Accountant\Accounts\AccountantDiscountController;
use App\Http\Controllers\AdmitStudent\Class\StudentManageSectionController;
use App\Http\Controllers\Accountant\Payroll\AccountantSalaryGradeController;
use App\Http\Controllers\AdmitStudent\StudentExams\StudentExamListController;
use App\Http\Controllers\Accountant\Payroll\AccountantSalaryPaymentController;
use App\Http\Controllers\AdmitStudent\StudentExams\StudentMarkSheetController;
use App\Http\Controllers\Accountant\Accounts\AccountantFeeCollectionController;
use App\Http\Controllers\AdmitStudent\StudentExams\StudentExamScheduleController;
use App\Http\Controllers\Teacher\DailyAttendance\TeacherStudentAttendanceController;
use App\Http\Controllers\AdmitStudent\DailyAttendance\AllStudentAttendanceController;
use App\Http\Controllers\AdmitStudent\StudentSchedule\AdmitStudentScheduleController;





Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



// Admin Routes with Middleware
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // // Admin Routes          Teacher Routes
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index'); // View all teachers
    Route::post('/teachers/store', [TeacherController::class, 'store'])->name('teachers.store'); // Add new teacher
    Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update'); // Update teacher
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy'); // Delete teacher


    // Admin Routes               Accountant Routes
    Route::get('/accountants', [AccountantController::class, 'index'])->name('accountants.index');
    Route::post('/accountants/store', [AccountantController::class, 'store'])->name('accountants.store');
    Route::put('/accountants/update/{accountant}', [AccountantController::class, 'update'])->name('accountants.update');
    Route::delete('/accountants/delete/{accountant}', [AccountantController::class, 'destroy'])->name('accountants.destroy');




    //// Admin Routes             Manage Class Routes
    Route::get('classes', [ManageClassController::class, 'index'])->name('classes.index');
    Route::post('classes', [ManageClassController::class, 'store'])->name('classes.store');
    Route::put('classes/{class}', [ManageClassController::class, 'update'])->name('classes.update');
    Route::delete('classes/{class}', [ManageClassController::class, 'destroy'])->name('classes.destroy');



    // // Admin Routes             Manage Section Routes
    Route::get('admin/sections', [ManageSectionController::class, 'index'])->name('sections.index');
    Route::post('admin/sections', [ManageSectionController::class, 'store'])->name('sections.store');
    Route::put('admin/sections/{section}', [ManageSectionController::class, 'update'])->name('sections.update');
    Route::delete('admin/sections/{section}', [ManageSectionController::class, 'destroy'])->name('sections.destroy');


    Route::get('assignments/index', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::post('assignments/store', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::put('assignments/{id}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('assignments/{id}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('admin/assignments/get-sections/{classId}', [AssignmentController::class, 'getSections']);
    Route::get('admin/assignments/get-subjects/{classId}', [AssignmentController::class, 'getSubjects']);
    Route::get('admin/assignments/get-sections/{scheduleId}', [AssignmentController::class, 'getSectionsBySchedule']);





    Route::get('submissions/index', [SubmissionController::class, 'index'])->name('submission.index');
    Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::put('/submissions/{id}', [SubmissionController::class, 'update'])->name('submissions.update');
    Route::delete('/submissions/{id}', [SubmissionController::class, 'destroy'])->name('submissions.destroy');
    Route::get('/submissions/download/{filename}', [SubmissionController::class, 'download'])->name('submissions.download');
    Route::get('/get-sections-by-class/{classId}', [SubmissionController::class, 'getSections']);






    // // Admin Routes            Subject Routes
    Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::put('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
    Route::get('/admin/get-subjects-by-class/{classId}', [SubjectController::class, 'getSubjectsByClass']);




    // // Admin Routes         AdmitStudent Routes
    Route::get('students', [AdmitStudentController::class, 'index'])->name('students.index');
    Route::post('students', [AdmitStudentController::class, 'store'])->name('students.store');
    Route::put('students/{student}', [AdmitStudentController::class, 'update'])->name('students.update');
    Route::delete('students/{student}', [AdmitStudentController::class, 'destroy'])->name('students.destroy');



    // Admin Routes             Academic Session Routes
    Route::get('/academic-sessions', [AcademicSessionController::class, 'index'])->name('academic_sessions.index');
    Route::post('/academic-sessions/store', [AcademicSessionController::class, 'store'])->name('academic_sessions.store');
    Route::put('/academic-sessions/update/{id}', [AcademicSessionController::class, 'update'])->name('academic_sessions.update');
    Route::delete('/academic-sessions/delete/{id}', [AcademicSessionController::class, 'destroy'])->name('academic_sessions.destroy');



    // Admin Routes          Student Attendance Routes
    Route::get('/student-attendance', [StudentAttendanceController::class, 'index'])->name('student_attendance.index');
    Route::get('/student-attendance/search', [StudentAttendanceController::class, 'search'])->name('student_attendance.search');
    Route::post('/student-attendance/store', [StudentAttendanceController::class, 'store'])->name('student_attendance.store');
    Route::get('/student_attendance/all', [StudentAttendanceController::class, 'allAttendance'])->name('student_attendance.all');



    // Admin Routes        Teacher Attendance Routes
    Route::get('/staff-attendance', [StaffAttendanceController::class, 'index'])->name('staff_attendance.index');
    Route::get('/staff-attendance/search', [StaffAttendanceController::class, 'search'])->name('staff_attendance.search');
    Route::post('/staff-attendance/store', [StaffAttendanceController::class, 'store'])->name('staff_attendance.store');
    Route::get('/staff-attendance/all', [StaffAttendanceController::class, 'allAttendance'])->name('staff_attendance.all');




    // Admin Routes         Exam List Routes
    Route::get('exams', [ExamListController::class, 'index'])->name('exams.index');
    Route::post('exams', [ExamListController::class, 'store'])->name('exams.store');
    Route::put('exams/{exam}', [ExamListController::class, 'update'])->name('exams.update');
    Route::delete('exams/{exam}', [ExamListController::class, 'destroy'])->name('exams.destroy');




    // Admin Routes       MarkEntry Routes
    Route::get('/marks-entry', [MarksEntryController::class, 'index'])->name('marks_entry.index');
    Route::get('/marks-entry/search', [MarksEntryController::class, 'search'])->name('marks_entry.search');
    Route::post('/marks-entry/store', [MarksEntryController::class, 'store'])->name('marks_entry.store');
    Route::get('/get-subjects/{classId}', [MarksEntryController::class, 'getSubjectsByClass'])->name('marks_entry.get_subjects_by_class');
    Route::put('marks-entry/{id}', [MarksEntryController::class, 'update'])->name('marks_entry.update');
    Route::delete('marks-entry/{id}', [MarksEntryController::class, 'destroy'])->name('marks_entry.destroy');




    // Admin Routes           MarkSheet Routes
    Route::get('/mark-sheet', [MarkSheetController::class, 'generateForm'])->name('marksheet.form');
    Route::post('/mark-sheet/generate', [MarkSheetController::class, 'generateMarkSheet'])->name('marksheet.generate');
    Route::get('/get-sections-by-class/{class_id}', [MarkSheetController::class, 'fetchSections']);
    Route::get('/get-students-by-section/{section_id}', [MarkSheetController::class, 'fetchStudents']);



    // Admin Routes          Teacher Routine Routes
    Route::get('/teacher-routine', [TeacherRoutineController::class, 'index'])->name('teacher_routine.index');
    Route::get('/teacher-routine/search', [TeacherRoutineController::class, 'search'])->name('teacher_routine.search');
    Route::post('/teacher-routines/store', [TeacherRoutineController::class, 'store'])->name('teacher_routines.store');




    // Admin Routes         Schedule Routes
    Route::get('schedules', [AllTeacherScheduleController::class, 'index'])->name('schedules.index');
    Route::post('schedules/store', [AllTeacherScheduleController::class, 'store'])->name('schedules.store');
    Route::put('schedules/update/{schedule}', [AllTeacherScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('schedules/destroy/{schedule}', [AllTeacherScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::get('/get-subjects-teachers/{classId}', [AllTeacherScheduleController::class, 'getSubjectsAndTeachers']);
    Route::get('/get-schedule/{classId}/{teacherId}', [AllTeacherScheduleController::class, 'getSchedule']);
    Route::get('/get-schedule-teacher/{teacherId}', [AllTeacherScheduleController::class, 'getScheduleByTeacher'])->name('schedules.byTeacher');
    Route::post('/check-schedule-clash', [AllTeacherScheduleController::class, 'checkScheduleClash']);



    // Admin Routes    Student Schedule
    Route::get('/student-schedules', [StudentScheduleController::class, 'index'])->name('student_schedule.index');
    Route::post('/student-schedules', [StudentScheduleController::class, 'store'])->name('student_schedule.store');
    Route::get('/fetch-schedules/{classId}/{sectionId}', [StudentScheduleController::class, 'fetchSchedules'])->name('student_schedule.fetchSchedules');
    Route::get('/fetch-student-schedule/{studentId}', [StudentScheduleController::class, 'fetchStudentSchedule'])->name('student_schedule.fetchStudentSchedule');
    Route::get('/get-subjects-by-class/{classId}', [StudentScheduleController::class, 'getSubjectsByClass']);
    Route::get('/get-students-by-class-section/{classId}/{sectionId}', [StudentScheduleController::class, 'getStudentsByClassSection']);
    Route::get('/get-schedules-by-class/{classId}', [StudentScheduleController::class, 'getSchedulesByClass']);
    Route::get('/student-schedules/{studentId}', [StudentScheduleController::class, 'getSchedules']);
    Route::get('/get-sections-by-class/{classId}', [StudentScheduleController::class, 'getSectionsByClass']);
    Route::put('/student-schedules/{id}', [StudentScheduleController::class, 'update'])->name('student_schedule.update');
    Route::delete('/student-schedules/{id}', [StudentScheduleController::class, 'destroy'])->name('student_schedule.destroy');





    // Admin Routes     staff list Routes
    Route::get('/staff', [StaffListController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffListController::class, 'store'])->name('staff.store');
    Route::put('/staff/{staff}', [StaffListController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffListController::class, 'destroy'])->name('staff.destroy');



    // Admin Routes        Staff Cards
    Route::get('/staff-cards', [StaffCardController::class, 'index'])->name('staff_cards.index');
    Route::get('/staff-cards/fetch', [StaffCardController::class, 'fetchByType'])->name('staff_cards.fetch_by_type');
    Route::post('/staff-cards/generate', [StaffCardController::class, 'generate'])->name('staff_cards.generate');



    // Admin RoutesS        tudent Cards Routes
    Route::get('/student-cards', [StudentCardController::class, 'index'])->name('student_cards.index');
    Route::get('/student-cards/fetch', [StudentCardController::class, 'fetchByClass'])->name('student_cards.fetch_by_class');
    Route::post('/student-cards/generate', [StudentCardController::class, 'generate'])->name('student_cards.generate');
    Route::get('/student-cards/sections', [StudentCardController::class, 'fetchSections'])->name('student_cards.fetch_sections');




    // Admin Routes     Fee Collection Routes
    Route::get('/admin/fee-collection', [FeeCollectionController::class, 'index'])->name('fee_collection.index');
    Route::post('/admin/fee-collection', [FeeCollectionController::class, 'store'])->name('fee_collection.store');
    Route::get('/admin/get-students-by-class/{class_id}', [FeeCollectionController::class, 'getStudentsByClass'])->name('students.byClass');



    // Admin Routes      Fee Type Routes
    Route::get('/admin/fee-types', [FeetypeController::class, 'index'])->name('fee_types.index');
    Route::post('/admin/fee-types', [FeetypeController::class, 'store'])->name('fee_types.store');
    Route::put('/admin/fee_types/{id}', [FeetypeController::class, 'update'])->name('fee_types.update');
    Route::delete('/admin/fee-types/{id}', [FeetypeController::class, 'destroy'])->name('fee_types.destroy');



    // Admin Routes         Discount Routes
    Route::get('/admin/discounts', [DiscountController::class, 'index'])->name('discounts.index');
    Route::post('/admin/discounts', [DiscountController::class, 'store'])->name('discounts.store');
    Route::put('/admin/discounts/{discount}', [DiscountController::class, 'update'])->name('discounts.update');
    Route::delete('/admin/discounts/{discount}', [DiscountController::class, 'destroy'])->name('discounts.destroy');


    // Admin Routes      Salary Grade Routes
    Route::get('salary-grade', [SalaryGradeController::class, 'index'])->name('payroll.salary_grade.index');
    Route::post('salary-grade', [SalaryGradeController::class, 'store'])->name('payroll.salary_grade.store');
    Route::get('/get-staff-by-type/{type}', [SalaryGradeController::class, 'getStaffByType']);
    Route::put('payroll/salary-grade/{id}', [SalaryGradeController::class, 'update'])->name('payroll.salary_grade.update');
    Route::delete('payroll/salary-grade/{id}', [SalaryGradeController::class, 'destroy'])->name('payroll.salary_grade.destroy');



    // Admin Routes       Salary Payment Routes
    Route::get('salary_payment', [SalaryPaymentController::class, 'index'])->name('payroll.salary_payment.index');
    Route::post('salary_payment', [SalaryPaymentController::class, 'store'])->name('payroll.salary_payment.store');



    // Admin Routes       Student Admit Card Routes
    Route::get('generate', [StudentAdmitCardController::class, 'generateForm'])->name('admit_cards.generate_form');
    Route::get('fetch_sections', [StudentAdmitCardController::class, 'fetchSections'])->name('admit_cards.fetch_sections');
    Route::get('fetch_students', [StudentAdmitCardController::class, 'fetchStudents'])->name('admit_cards.fetch_students');
    Route::post('generate', [StudentAdmitCardController::class, 'generateAdmitCard'])->name('admit_cards.generate');



    // Admin Routes       ExamSchedule Routes
    Route::get('/exam-schedule', [ExamScheduleController::class, 'index'])->name('exam.schedule.index');
    Route::post('/exam-schedule', [ExamScheduleController::class, 'store'])->name('exam.schedule.store');
    Route::put('/exam-schedule/{id}', [ExamScheduleController::class, 'update'])->name('exam.schedule.update');
    Route::delete('/exam-schedule/{id}', [ExamScheduleController::class, 'destroy'])->name('exam.schedule.destroy');


    // Admin Routes      Leave Type Routes
    Route::get('/admin/leave-types', [LeaveTypeController::class, 'index'])->name('leave-type.index');
    Route::post('/admin/leave-types', [LeaveTypeController::class, 'store'])->name('leave-type.store');
    Route::put('/admin/leave-types/{id}', [LeaveTypeController::class, 'update'])->name('leave-type.update');
    Route::delete('/admin/leave-types/{id}', [LeaveTypeController::class, 'destroy'])->name('leave-type.destroy');


    // Admin Routes     LeaveApplication
    Route::get('student_leave', [StudentLeaveApplicationController::class, 'index'])->name('student_leave.index');
    Route::post('student_leave', [StudentLeaveApplicationController::class, 'store'])->name('student_leave.store');
    Route::get('student_leave/{id}/edit', [StudentLeaveApplicationController::class, 'edit'])->name('student_leave.edit');
    Route::put('student_leave/{id}', [StudentLeaveApplicationController::class, 'update'])->name('student_leave.update');
    Route::delete('student_leave/{id}', [StudentLeaveApplicationController::class, 'destroy'])->name('student_leave.destroy');

    // Fetch sections based on class_id
    Route::get('fetch/sections', [StudentLeaveApplicationController::class, 'fetchSections'])->name('fetch.sections');

    // Fetch students based on class_id
    Route::get('fetch/students', [StudentLeaveApplicationController::class, 'fetchStudents'])->name('fetch.students');

    // Fetch student leave types (excluding teacher and accountant types)
    Route::get('fetch/student-leave-types', [StudentLeaveApplicationController::class, 'fetchStudentLeaveTypes'])->name('fetch.student.leave.types');
    Route::post('student-leave/{id}/change-status', [StudentLeaveApplicationController::class, 'changeStatus'])->name('student-leave.changeStatus');

    // web.php ya routes file
    Route::get('student-leave/approved', [StudentLeaveApplicationController::class, 'approvedLeaves'])
        ->name('student-leave.approved');

    Route::get('student-leave/declined', [StudentLeaveApplicationController::class, 'declinedLeaves'])
        ->name('student-leave.declined');







    // Teacher Leave Routes
    Route::get('teacher-leave', [TeacherLeaveApplicationController::class, 'index'])->name('teacher-leave.index');
    Route::post('teacher-leave', [TeacherLeaveApplicationController::class, 'store'])->name('teacher-leave.store');
    Route::put('teacher-leave/{id}', [TeacherLeaveApplicationController::class, 'update'])->name('teacher-leave.update');
    Route::delete('teacher-leave/{id}', [TeacherLeaveApplicationController::class, 'destroy'])->name('teacher-leave.destroy');
    Route::post('teacher-leave/change-status/{id}', [TeacherLeaveApplicationController::class, 'changeStatus'])->name('teacher-leave.changeStatus');
    Route::get('fetch-staff/{type}', [TeacherLeaveApplicationController::class, 'fetchStaffByType']);
    Route::get('fetch-leave-types/{type}', [TeacherLeaveApplicationController::class, 'fetchLeaveTypesByStaffType']);



    //StudentLeaveApplication Routes
    Route::get('student-leave', [StudentLeaveApplicationController::class, 'index'])->name('student-leave.index');
    Route::post('student-leave', [StudentLeaveApplicationController::class, 'store'])->name('student-leave.store');
    Route::put('student-leave/{id}', [StudentLeaveApplicationController::class, 'update'])->name('student-leave.update');
    Route::delete('student-leave/{id}', [StudentLeaveApplicationController::class, 'destroy'])->name('student-leave.destroy');
    Route::get('fetch-sections/{classId}', [StudentLeaveApplicationController::class, 'fetchSectionsByClass']);
    Route::get('fetch-applicants/{classId}', [StudentLeaveApplicationController::class, 'fetchApplicantsByClass']);
});



// Teacher Routes With Middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teachers.dashboard');


    // Teacher Routes     Manage Class Routes
    Route::get('/teacher/manageclasses', [TeacherManageClassController::class, 'index'])->name('teachers.classes.index');
    Route::post('/teacher/manageclasses', [TeacherManageClassController::class, 'store'])->name('teachers.classes.store');
    Route::put('/teacher/manageclasses/{id}', [TeacherManageClassController::class, 'update'])->name('teachers.classes.update');
    Route::delete('/teacher/manageclasses/{id}', [TeacherManageClassController::class, 'destroy'])->name('teachers.classes.destroy');


    // Teacher Routes             Manage Section Routes
    Route::get('/teacher/sections', [TeacherManageSectionController::class, 'index'])->name('teachers.sections.index');
    Route::post('/teacher/sections', [TeacherManageSectionController::class, 'store'])->name('teachers.sections.store');
    Route::put('/teacher/sections/{id}', [TeacherManageSectionController::class, 'update'])->name('teachers.sections.update');
    Route::delete('/teacher/sections/{id}', [TeacherManageSectionController::class, 'destroy'])->name('teachers.sections.destroy');




    // Teacher Routes           Schedule Routes
    Route::get('teachers/schedules', [TeacherScheduleController::class, 'index'])->name('teachers.schedules.index');
    Route::get('get-schedule-teacher/{teacherId}', [TeacherScheduleController::class, 'getScheduleByTeacher']);





    // Teacher Routes         Subject Routes
    Route::get('teachers/subjects', [TeacherSubjectController::class, 'index'])->name('teachers.subjects.index');
    Route::post('teachers/subjects', [TeacherSubjectController::class, 'store'])->name('teachers.subjects.store');
    Route::put('teachers/subjects/{subject}', [TeacherSubjectController::class, 'update'])->name('teachers.subjects.update');
    Route::get('teachers/subjects/class/{classId}', [TeacherSubjectController::class, 'getSubjectsByClass'])->name('teachers.subjects.getByClass');
    Route::delete('teachers/subjects/{subject}', [TeacherSubjectController::class, 'destroy'])->name('teachers.subjects.destroy');



    // Teacher Routes       Admit Student Routes
    Route::get('teachers/students', [TeacherAdmitStudentController::class, 'index'])->name('teachers.students.index');




    // Teacher Routes       Student Attendance Routes
    Route::get('teachers/dailyattendance/student-attendance', [TeacherStudentAttendanceController::class, 'index'])->name('teachers.student_attendance.index');
    Route::get('teachers/dailyattendance/student-attendance/search', [TeacherStudentAttendanceController::class, 'search'])->name('teachers.student_attendance.search'); // Change POST to GET
    Route::post('teachers/dailyattendance/student-attendance/store', [TeacherStudentAttendanceController::class, 'store'])->name('teachers.student_attendance.store');



    // Teacher Routes        Exam List Routes
    Route::get('teachers/exams', [TeacherExamListController::class, 'index'])->name('teachers.exams.index');


    // Teacher Routes      ExamSchedule Routes
    Route::get('teachers/exams/schedule', [TeacherExamScheduleController::class, 'index'])->name('teachers.exam.schedule.index');
    Route::post('teachers/exams/schedule/store', [TeacherExamScheduleController::class, 'store'])->name('teachers.exam.schedule.store');
    Route::put('teachers/exams/schedule/{id}', [TeacherExamScheduleController::class, 'update'])->name('teachers.exam.schedule.update');
    Route::delete('teachers/exams/schedule/{id}', [TeacherExamScheduleController::class, 'destroy'])->name('teachers.exam.schedule.destroy');





    //Teacher Routes           Mark Entry routes
    Route::get('/marks-entry', [MarksEntryController::class, 'index'])->name('marks_entry.index');
    Route::get('/marks-entry/search', [MarksEntryController::class, 'search'])->name('marks_entry.search');
    Route::post('/marks-entry/store', [MarksEntryController::class, 'store'])->name('marks_entry.store');
    Route::get('/get-subjects/{classId}', [MarksEntryController::class, 'getSubjectsByClass'])->name('marks_entry.get_subjects_by_class');
    Route::put('marks-entry/{id}', [MarksEntryController::class, 'update'])->name('marks_entry.update');
    Route::delete('marks-entry/{id}', [MarksEntryController::class, 'destroy'])->name('marks_entry.destroy');



    //Teacher Routes             Mark Sheet Routes
    Route::get('/mark-sheet', [MarkSheetController::class, 'generateForm'])->name('marksheet.form');
    Route::post('/mark-sheet/generate', [MarkSheetController::class, 'generateMarkSheet'])->name('marksheet.generate');
    Route::get('/get-sections-by-class/{class_id}', [MarkSheetController::class, 'fetchSections']);
    Route::get('/get-students-by-section/{section_id}', [MarkSheetController::class, 'fetchStudents']);


    // Teacher Assignments
    Route::get('teacher/assignments', [TeacherAssignmentController::class, 'index'])->name('teacher.assignments.index');
    Route::post('teacher/assignments', [TeacherAssignmentController::class, 'store'])->name('teacher.assignments.store');
    Route::put('teacher/assignments/{id}', [TeacherAssignmentController::class, 'update'])->name('teacher.assignments.update');
    Route::delete('teacher/assignments/{id}', [TeacherAssignmentController::class, 'destroy'])->name('teacher.assignments.destroy');
    // For AJAX dynamic loading
    Route::get('teacher/assignments/get-sections/{classId}', [TeacherAssignmentController::class, 'getSections'])->name('teacher.assignments.getSections');
    Route::get('teacher/assignments/get-subjects/{classId}', [TeacherAssignmentController::class, 'getSubjects'])->name('teacher.assignments.getSubjects');



    Route::get('teacher/submissions', [TeacherSubmissionController::class, 'index'])->name('teacher.submission.index');
    Route::post('teacher/submissions', [TeacherSubmissionController::class, 'store'])->name('teacher.submission.store');
    Route::put('teacher/submissions/{id}', [TeacherSubmissionController::class, 'update'])->name('teacher.submission.update');
    Route::get('teacher/submissions/download/{filename}', [TeacherSubmissionController::class, 'download'])->name('teacher.submission.download');
    Route::delete('teacher/submissions/{id}', [TeacherSubmissionController::class, 'destroy'])->name('teacher.submission.destroy');
});



// Accountant Dashboard Route
Route::middleware(['auth'])->group(function () {
    Route::get('accountant/dashboard', [AccountantDashboardController::class, 'index'])->name('accountants.dashboard');


    // Accountant Routes SalaryGrade
    Route::get('/accountants/payroll/salary-grades', [AccountantSalaryGradeController::class, 'index'])->name('accountants.payroll.salary_grade.index');



    // Accountant Routes SalaryPayment
    Route::get('/accountants/payroll/salary-payments', [AccountantSalaryPaymentController::class, 'index'])->name('accountants.payroll.salary_payment.index');
    Route::post('/accountants/payroll/salary-payments', [AccountantSalaryPaymentController::class, 'store'])->name('accountants.payroll.salary_payment.store');
    Route::get('/get-staff-by-type/{type}', [AccountantSalaryPaymentController::class, 'getStaffByType']);



    // Accountant Routes Discount
    Route::get('/accountants/discounts', [AccountantDiscountController::class, 'index'])->name('accountants.accounts.discount.index');
    Route::post('/accountants/discounts', [AccountantDiscountController::class, 'store'])->name('accountants.accounts.discount.store');
    Route::put('/accountants/discounts/{discount}', [AccountantDiscountController::class, 'update'])->name('accountants.accounts.discount.update');
    Route::delete('/accountants/discounts/{discount}', [AccountantDiscountController::class, 'destroy'])->name('accountants.accounts.discount.destroy');



    // Accountant Routes FeeCollection Routes
    Route::get('/accountants/fee-collection', [AccountantFeeCollectionController::class, 'create'])->name('accountants.fee_collection.create');
    Route::post('/accountants/fee-collection', [AccountantFeeCollectionController::class, 'store'])->name('accountants.fee_collection.store');
    Route::get('/accountants/fee-collection/students/{class_id}', [AccountantFeeCollectionController::class, 'getStudentsByClass'])->name('accountants.fee_collection.get_students_by_class');


    // Accountant Routes Fee Type
    Route::get('/accountants/fee-types', [AccountantFeetypeController::class, 'index'])->name('accountants.fee_type.index');
    Route::post('/accountants/fee-types', [AccountantFeetypeController::class, 'store'])->name('accountants.fee_type.store');
    Route::put('/accountants/fee-types/{id}', [AccountantFeetypeController::class, 'update'])->name('accountants.fee_type.update');
    Route::delete('/accountants/fee-types/{id}', [AccountantFeetypeController::class, 'destroy'])->name('accountants.fee_type.destroy');



    // Accountant Routes Session
    Route::get('/accountants/academic-sessions', [SessionController::class, 'index'])->name('accountants.academic_sessions.index');
});



// Student Dashboard Route
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [AdmitStudentDashboardController::class, 'index'])->name('admitstudents.dashboard');


    // routes/web.php

    Route::get('admitstudents/assignments', [AllAssignmentController::class, 'index'])
        ->name('admitstudents.assignments.index');


    // Student submissions
    Route::get('admitstudent/submissions', [AllSubmissionController::class, 'index'])
        ->name('admitstudent.submissions.index');
    Route::post('admitstudent/submissions', [AllSubmissionController::class, 'store'])
        ->name('admitstudent.submissions.store');
    Route::put('admitstudent/submissions/{id}', [AllSubmissionController::class, 'update'])
        ->name('admitstudent.submissions.update');
    Route::delete('admitstudent/submissions/{id}', [AllSubmissionController::class, 'destroy'])
        ->name('admitstudent.submissions.destroy');
    Route::get('admitstudent/submissions/download/{filename}', [AllSubmissionController::class, 'download'])
        ->name('admitstudent.submissions.download');


    // Student Routes             Manage Class Routes
    Route::get('manageclasses', [StudentManageClassController::class, 'index'])->name('manageclasses.index');



    // Student Routes             Manage Section Routes
    Route::get('managesections', [StudentManageSectionController::class, 'index'])->name('managesections.index');



    // Student Routes         Exam List Routes
    Route::get('admitstudent/exams', [StudentExamListController::class, 'index'])->name('admitstudents.exams.index');
    Route::post('admitstudent/exams', [StudentExamListController::class, 'store'])->name('admitstudents.exams.store');
    Route::put('admitstudent/exams/{exam}', [StudentExamListController::class, 'update'])->name('admitstudents.exams.update');
    Route::delete('admitstudent/exams/{exam}', [StudentExamListController::class, 'destroy'])->name('admitstudents.exams.destroy');


    // Student Routes       StudentExamSchedule Routes
    Route::get('/studentexam/exam-schedule', [StudentExamScheduleController::class, 'index'])->name('admitstudents.exam.schedule.index');


    //Student ROutes        StudentMarkSheet
    Route::get('/student/mark-sheet', [StudentMarkSheetController::class, 'showMarkSheet'])->name('admitstudent.student.marksheet.form');

    //Student ROutes        Student Subject Controller
    Route::get('/student/subjects/index', [StudentSubjectController::class, 'index'])->name('student.subjects.index');


    // Named Routes for Student Schedule
    Route::get('/AdmitStudent/student-schedules', [AdmitStudentScheduleController::class, 'index'])->name('admitstudent.student_schedule.index');
    Route::get('/admitstudent/student-schedule/{student_id}', [AdmitStudentScheduleController::class, 'fetchStudentScheduleById']);



    // Student Attendance Routes
    Route::get('admitstudents/dailyattendance/student-attendance', [AllStudentAttendanceController::class, 'index'])
        ->name('student_attendance.index');
});
