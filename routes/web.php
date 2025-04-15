<?php

use App\Models\ManageClass;
use Illuminate\Support\Facades\Route;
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
use App\Http\Controllers\Exams\MarksEntryController;
use App\Http\Controllers\Staff\AccountantController;
use App\Http\Controllers\Accounts\DiscountController;
use App\Http\Controllers\Cards\StudentCardController;
use App\Http\Controllers\Class\ManageClassController;
use App\Http\Controllers\Exams\ExamScheduleController;
use App\Http\Controllers\Class\ManageSectionController;
use App\Http\Controllers\Payroll\SalaryGradeController;
use App\Http\Controllers\Staff\StaffDashboardController;
use App\Http\Controllers\Payroll\SalaryPaymentController;
use App\Http\Controllers\Students\AdmitStudentController;
use App\Http\Controllers\Accounts\FeeCollectionController;
use App\Http\Controllers\Cards\StudentAdmitCardController;
use App\Http\Controllers\Students\AcademicSessionController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Students\StudentDashboardController;
use App\Http\Controllers\ClassRoutine\TeacherRoutineController;
use App\Http\Controllers\Teacher\Class\TeacherScheduleController;
use App\Http\Controllers\Teacher\Exams\TeacherExamListController;
use App\Http\Controllers\Teacher\Subject\TeacherSubjectController;
use App\Http\Controllers\Teacher\Class\TeacherManageClassController;
use App\Http\Controllers\DailyAttendance\StudentAttendanceController;
use App\Http\Controllers\DailyAttendance\TeacherAttendanceController;
use App\Http\Controllers\Teacher\Exams\TeacherExamScheduleController;
use App\Http\Controllers\Teacher\Class\TeacherManageSectionController;
use App\Http\Controllers\Teacher\Students\TeacherAdmitStudentController;
use App\Http\Controllers\Teacher\DailyAttendance\TeacherStudentAttendanceController;





Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Teacher Routes
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index'); // View all teachers
    Route::post('/teachers/store', [TeacherController::class, 'store'])->name('teachers.store'); // Add new teacher
    Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update'); // Update teacher
    Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy'); // Delete teacher

    Route::get('/accountants', [AccountantController::class, 'index'])->name('accountants.index');
    Route::post('/accountants/store', [AccountantController::class, 'store'])->name('accountants.store');
    Route::put('/accountants/update/{accountant}', [AccountantController::class, 'update'])->name('accountants.update');
    Route::delete('/accountants/delete/{accountant}', [AccountantController::class, 'destroy'])->name('accountants.destroy');



    // Manage Class Routes
    Route::get('classes', [ManageClassController::class, 'index'])->name('classes.index');
    Route::post('classes', [ManageClassController::class, 'store'])->name('classes.store');
    Route::put('classes/{class}', [ManageClassController::class, 'update'])->name('classes.update');
    Route::delete('classes/{class}', [ManageClassController::class, 'destroy'])->name('classes.destroy');



    // Manage Section Routes
    Route::get('sections', [ManageSectionController::class, 'index'])->name('sections.index');
    Route::post('sections', [ManageSectionController::class, 'store'])->name('sections.store');
    Route::put('sections/{section}', [ManageSectionController::class, 'update'])->name('sections.update');
    Route::delete('sections/{section}', [ManageSectionController::class, 'destroy'])->name('sections.destroy');



    // Subject Routes
    Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::put('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
    Route::get('/admin/get-subjects-by-class/{classId}', [SubjectController::class, 'getSubjectsByClass']);




    // Student Routes
    Route::get('students', [AdmitStudentController::class, 'index'])->name('students.index');
    Route::post('students', [AdmitStudentController::class, 'store'])->name('students.store');
    Route::put('students/{student}', [AdmitStudentController::class, 'update'])->name('students.update');
    Route::delete('students/{student}', [AdmitStudentController::class, 'destroy'])->name('students.destroy');




    Route::get('/academic-sessions', [AcademicSessionController::class, 'index'])->name('academic_sessions.index');
    Route::post('/academic-sessions/store', [AcademicSessionController::class, 'store'])->name('academic_sessions.store');
    Route::put('/academic-sessions/update/{id}', [AcademicSessionController::class, 'update'])->name('academic_sessions.update');
    Route::delete('/academic-sessions/delete/{id}', [AcademicSessionController::class, 'destroy'])->name('academic_sessions.destroy');



    Route::get('/student-attendance', [StudentAttendanceController::class, 'index'])->name('student_attendance.index');
    Route::get('/student-attendance/search', [StudentAttendanceController::class, 'search'])->name('student_attendance.search');
    Route::post('/student-attendance/store', [StudentAttendanceController::class, 'store'])->name('student_attendance.store');



    Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'index'])->name('teacher_attendance.index');
    Route::get('/teacher-attendance/search', [TeacherAttendanceController::class, 'search'])->name('teacher_attendance.search');
    Route::post('/teacher-attendance/store', [TeacherAttendanceController::class, 'store'])->name('teacher_attendance.store');



    Route::get('exams', [ExamListController::class, 'index'])->name('exams.index');
    Route::post('exams', [ExamListController::class, 'store'])->name('exams.store');
    Route::put('exams/{exam}', [ExamListController::class, 'update'])->name('exams.update');
    Route::delete('exams/{exam}', [ExamListController::class, 'destroy'])->name('exams.destroy');


    Route::get('/marks-entry', [MarksEntryController::class, 'index'])->name('marks_entry.index');
    Route::get('/marks-entry/search', [MarksEntryController::class, 'search'])->name('marks_entry.search');
    Route::post('/marks-entry/store', [MarksEntryController::class, 'store'])->name('marks_entry.store');
    Route::get('/get-subjects/{classId}', [MarksEntryController::class, 'getSubjectsByClass'])->name('marks_entry.get_subjects_by_class');
    Route::put('marks-entry/{id}', [MarksEntryController::class, 'update'])->name('marks_entry.update');
    Route::delete('marks-entry/{id}', [MarksEntryController::class, 'destroy'])->name('marks_entry.destroy');



    Route::get('/mark-sheet', [MarkSheetController::class, 'generateForm'])->name('marksheet.form');
    Route::post('/mark-sheet/generate', [MarkSheetController::class, 'generateMarkSheet'])->name('marksheet.generate');
    Route::get('/get-sections-by-class/{class_id}', [MarkSheetController::class, 'fetchSections']);
    Route::get('/get-students-by-section/{section_id}', [MarkSheetController::class, 'fetchStudents']);







    Route::get('/teacher-routine', [TeacherRoutineController::class, 'index'])->name('teacher_routine.index');
    Route::get('/teacher-routine/search', [TeacherRoutineController::class, 'search'])->name('teacher_routine.search');



    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('schedules/store', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('schedules/update/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('schedules/destroy/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::get('/get-subjects-teachers/{classId}', [ScheduleController::class, 'getSubjectsAndTeachers']);
    Route::get('/get-schedule/{classId}/{teacherId}', [ScheduleController::class, 'getSchedule']);
    Route::get('/get-schedule-teacher/{teacherId}', [ScheduleController::class, 'getScheduleByTeacher']);
    Route::post('/check-schedule-clash', [ScheduleController::class, 'checkScheduleClash']);




    Route::get('/accountants', [AccountantController::class, 'index'])->name('accountants.index');
    Route::post('/accountants/store', [AccountantController::class, 'store'])->name('accountants.store');
    Route::delete('/accountants/{accountant}', [AccountantController::class, 'destroy'])->name('accountants.destroy');



    // Route to show staff list
    Route::get('/staff', [StaffListController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffListController::class, 'store'])->name('staff.store');
    Route::put('/staff/{staff}', [StaffListController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffListController::class, 'destroy'])->name('staff.destroy');



    // Staff Cards
    Route::get('/staff-cards', [StaffCardController::class, 'index'])->name('staff_cards.index');
    Route::get('/staff-cards/fetch', [StaffCardController::class, 'fetchByType'])->name('staff_cards.fetch_by_type');
    Route::post('/staff-cards/generate', [StaffCardController::class, 'generate'])->name('staff_cards.generate');


    // Student Cards Routes
    Route::get('/student-cards', [StudentCardController::class, 'index'])->name('student_cards.index');
    Route::get('/student-cards/fetch', [StudentCardController::class, 'fetchByClass'])->name('student_cards.fetch_by_class');
    Route::post('/student-cards/generate', [StudentCardController::class, 'generate'])->name('student_cards.generate');
    Route::get('/student-cards/sections', [StudentCardController::class, 'fetchSections'])->name('student_cards.fetch_sections');





    Route::get('/fee-collection', [FeeCollectionController::class, 'create'])->name('fee_collection.create');
    Route::post('/fee-collection', [FeeCollectionController::class, 'store'])->name('fee_collection.store');
    Route::get('/get-students-by-class/{class_id}', [FeeCollectionController::class, 'getStudentsByClass']);


    Route::get('/fee-types', [FeetypeController::class, 'index'])->name('fee_types.index');
    Route::post('/fee-types', [FeetypeController::class, 'store'])->name('fee_types.store');
    Route::put('/fee_types/{id}', [FeetypeController::class, 'update'])->name('fee_types.update');
    Route::delete('/fee-types/{id}', [FeetypeController::class, 'destroy'])->name('fee_types.destroy');



    Route::get('/discounts', [DiscountController::class, 'index'])->name('discounts.index');
    Route::post('/discounts', [DiscountController::class, 'store'])->name('discounts.store');
    Route::put('/discounts/{discount}', [DiscountController::class, 'update'])->name('discounts.update');
    Route::delete('/discounts/{discount}', [DiscountController::class, 'destroy'])->name('discounts.destroy');



    Route::get('salary-grade', [SalaryGradeController::class, 'index'])->name('payroll.salary_grade.index');
    Route::post('salary-grade', [SalaryGradeController::class, 'store'])->name('payroll.salary_grade.store');
    Route::get('/get-staff-by-type/{type}', [SalaryGradeController::class, 'getStaffByType']);
    Route::put('payroll/salary-grade/{id}', [SalaryGradeController::class, 'update'])->name('payroll.salary_grade.update');
    Route::delete('payroll/salary-grade/{id}', [SalaryGradeController::class, 'destroy'])->name('payroll.salary_grade.destroy');


    Route::get('salary_payment', [SalaryPaymentController::class, 'index'])->name('payroll.salary_payment.index');
    Route::post('salary_payment', [SalaryPaymentController::class, 'store'])->name('payroll.salary_payment.store');


    Route::get('generate', [StudentAdmitCardController::class, 'generateForm'])->name('admit_cards.generate_form');
    Route::get('fetch_sections', [StudentAdmitCardController::class, 'fetchSections'])->name('admit_cards.fetch_sections');
    Route::get('fetch_students', [StudentAdmitCardController::class, 'fetchStudents'])->name('admit_cards.fetch_students');
    Route::post('generate', [StudentAdmitCardController::class, 'generateAdmitCard'])->name('admit_cards.generate');




    Route::get('/exam-schedule', [ExamScheduleController::class, 'index'])->name('exam.schedule.index');
    Route::post('/exam-schedule', [ExamScheduleController::class, 'store'])->name('exam.schedule.store');
    Route::put('/exam-schedule/{id}', [ExamScheduleController::class, 'update'])->name('exam.schedule.update');
    Route::delete('/exam-schedule/{id}', [ExamScheduleController::class, 'destroy'])->name('exam.schedule.destroy');




});

// Student Dashboard Route (Only Accessible to Authenticated Students)
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teachers.dashboard');


    // Teacher Manage Class Routes
    Route::get('/teacher/classes', [TeacherManageClassController::class, 'index'])->name('teachers.classes.index');
    Route::post('/teacher/classes', [TeacherManageClassController::class, 'store'])->name('teachers.classes.store');
    Route::put('/teacher/classes/{id}', [TeacherManageClassController::class, 'update'])->name('teachers.classes.update');
    Route::delete('/teacher/classes/{id}', [TeacherManageClassController::class, 'destroy'])->name('teachers.classes.destroy');


    // Teacher Manage Section Routes
    Route::get('/teacher/sections', [TeacherManageSectionController::class, 'index'])->name('teachers.sections.index');
    Route::post('/teacher/sections', [TeacherManageSectionController::class, 'store'])->name('teachers.sections.store');
    Route::put('/teacher/sections/{id}', [TeacherManageSectionController::class, 'update'])->name('teachers.sections.update');
    Route::delete('/teacher/sections/{id}', [TeacherManageSectionController::class, 'destroy'])->name('teachers.sections.destroy');




    // Schedule Routes
    Route::get('teachers/schedules', [TeacherScheduleController::class, 'index'])->name('teachers.schedules.index');
    Route::post('teachers/schedules', [TeacherScheduleController::class, 'store'])->name('teachers.schedules.store');
    Route::put('teachers/schedules/{schedule}', [TeacherScheduleController::class, 'update'])->name('teachers.schedules.update');
    Route::get('get-subjects-teachers/{classId}', [TeacherScheduleController::class, 'getSubjectsAndTeachers']);
    Route::get('teachers/schedules/{classId}/{teacherId}', [TeacherScheduleController::class, 'getSchedule']);
    Route::get('teachers/schedules/teacher/{teacherId}', [TeacherScheduleController::class, 'getScheduleByTeacher']);
    Route::post('check-schedule-clash', [TeacherScheduleController::class, 'checkScheduleClash']);
    Route::delete('teachers/schedules/{schedule}', [TeacherScheduleController::class, 'destroy'])->name('teachers.schedules.destroy');






    // Subject Routes
    Route::get('teachers/subjects', [TeacherSubjectController::class, 'index'])->name('teachers.subjects.index');
    Route::post('teachers/subjects', [TeacherSubjectController::class, 'store'])->name('teachers.subjects.store');
    Route::put('teachers/subjects/{subject}', [TeacherSubjectController::class, 'update'])->name('teachers.subjects.update');
    Route::get('teachers/subjects/class/{classId}', [TeacherSubjectController::class, 'getSubjectsByClass'])->name('teachers.subjects.getByClass');
    Route::delete('teachers/subjects/{subject}', [TeacherSubjectController::class, 'destroy'])->name('teachers.subjects.destroy');



    // Admit Student Routes
    Route::get('teachers/students', [TeacherAdmitStudentController::class, 'index'])->name('teachers.students.index');


    // Student Attendance Routes
    Route::get('teachers/dailyattendance/student-attendance', [TeacherStudentAttendanceController::class, 'index'])->name('teachers.student_attendance.index');
    Route::get('teachers/dailyattendance/student-attendance/search', [TeacherStudentAttendanceController::class, 'search'])->name('teachers.student_attendance.search'); // Change POST to GET
    Route::post('teachers/dailyattendance/student-attendance/store', [TeacherStudentAttendanceController::class, 'store'])->name('teachers.student_attendance.store');



    // Exam List Routes
    Route::get('teachers/exams', [TeacherExamListController::class, 'index'])->name('teachers.exams.index');



    Route::get('teachers/exams/schedule', [TeacherExamScheduleController::class, 'index'])->name('teachers.exam.schedule.index');
    Route::post('teachers/exams/schedule/store', [TeacherExamScheduleController::class, 'store'])->name('teachers.exam.schedule.store');
    Route::put('teachers/exams/schedule/{id}', [TeacherExamScheduleController::class, 'update'])->name('teachers.exam.schedule.update');
    Route::delete('teachers/exams/schedule/{id}', [TeacherExamScheduleController::class, 'destroy'])->name('teachers.exam.schedule.destroy');





    // Mark Entry routes
    Route::get('/marks-entry', [MarksEntryController::class, 'index'])->name('marks_entry.index');
    Route::get('/marks-entry/search', [MarksEntryController::class, 'search'])->name('marks_entry.search');
    Route::post('/marks-entry/store', [MarksEntryController::class, 'store'])->name('marks_entry.store');
    Route::get('/get-subjects/{classId}', [MarksEntryController::class, 'getSubjectsByClass'])->name('marks_entry.get_subjects_by_class');
    Route::put('marks-entry/{id}', [MarksEntryController::class, 'update'])->name('marks_entry.update');
    Route::delete('marks-entry/{id}', [MarksEntryController::class, 'destroy'])->name('marks_entry.destroy');



    // Mark Sheet Routes
    Route::get('/mark-sheet', [MarkSheetController::class, 'generateForm'])->name('marksheet.form');
    Route::post('/mark-sheet/generate', [MarkSheetController::class, 'generateMarkSheet'])->name('marksheet.generate');
    Route::get('/get-sections-by-class/{class_id}', [MarkSheetController::class, 'fetchSections']);
    Route::get('/get-students-by-section/{section_id}', [MarkSheetController::class, 'fetchStudents']);


});



// Staff Dashboard Route (Only Accessible to Authenticated Staff)
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
});

