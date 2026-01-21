<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// api routes that need auth

Route::middleware(['auth:api', 'rbac'])->group(function () {


/* routes for Arrear Controller  */	
	Route::get('arrear/', 'ArrearController@index');
	Route::get('arrear/index', 'ArrearController@index');
	Route::get('arrear/index/{filter?}/{filtervalue?}', 'ArrearController@index');	
	Route::get('arrear/view/{rec_id}', 'ArrearController@view');	
	Route::post('arrear/add', 'ArrearController@add');	
	Route::any('arrear/edit/{rec_id}', 'ArrearController@edit');	
	Route::any('arrear/delete/{rec_id}', 'ArrearController@delete');

/* routes for Attendance Controller  */	
	Route::get('attendance/', 'AttendanceController@index');
	Route::get('attendance/index', 'AttendanceController@index');
	Route::get('attendance/index/{filter?}/{filtervalue?}', 'AttendanceController@index');	
	Route::get('attendance/view/{rec_id}', 'AttendanceController@view');	
	Route::post('attendance/add', 'AttendanceController@add');	
	Route::any('attendance/edit/{rec_id}', 'AttendanceController@edit');	
	Route::any('attendance/delete/{rec_id}', 'AttendanceController@delete');

/* routes for Certificate Controller  */	
	Route::get('certificate/', 'CertificateController@index');
	Route::get('certificate/index', 'CertificateController@index');
	Route::get('certificate/index/{filter?}/{filtervalue?}', 'CertificateController@index');	
	Route::get('certificate/view/{rec_id}', 'CertificateController@view');	
	Route::post('certificate/add', 'CertificateController@add');	
	Route::any('certificate/edit/{rec_id}', 'CertificateController@edit');	
	Route::any('certificate/delete/{rec_id}', 'CertificateController@delete');

/* routes for Facultyallocation Controller  */	
	Route::get('facultyallocation/', 'FacultyallocationController@index');
	Route::get('facultyallocation/index', 'FacultyallocationController@index');
	Route::get('facultyallocation/index/{filter?}/{filtervalue?}', 'FacultyallocationController@index');	
	Route::get('facultyallocation/view/{rec_id}', 'FacultyallocationController@view');	
	Route::post('facultyallocation/add', 'FacultyallocationController@add');	
	Route::any('facultyallocation/edit/{rec_id}', 'FacultyallocationController@edit');	
	Route::any('facultyallocation/delete/{rec_id}', 'FacultyallocationController@delete');

/* routes for Hostel Controller  */	
	Route::get('hostel/', 'HostelController@index');
	Route::get('hostel/index', 'HostelController@index');
	Route::get('hostel/index/{filter?}/{filtervalue?}', 'HostelController@index');	
	Route::get('hostel/view/{rec_id}', 'HostelController@view');	
	Route::post('hostel/add', 'HostelController@add');	
	Route::any('hostel/edit/{rec_id}', 'HostelController@edit');	
	Route::any('hostel/delete/{rec_id}', 'HostelController@delete');

/* routes for Marks Controller  */	
	Route::get('marks/', 'MarksController@index');
	Route::get('marks/index', 'MarksController@index');
	Route::get('marks/index/{filter?}/{filtervalue?}', 'MarksController@index');	
	Route::get('marks/view/{rec_id}', 'MarksController@view');	
	Route::post('marks/add', 'MarksController@add');	
	Route::any('marks/edit/{rec_id}', 'MarksController@edit');	
	Route::any('marks/delete/{rec_id}', 'MarksController@delete');

/* routes for Mentor Controller  */	
	Route::get('mentor/', 'MentorController@index');
	Route::get('mentor/index', 'MentorController@index');
	Route::get('mentor/index/{filter?}/{filtervalue?}', 'MentorController@index');	
	Route::get('mentor/view/{rec_id}', 'MentorController@view');	
	Route::post('mentor/add', 'MentorController@add');	
	Route::any('mentor/edit/{rec_id}', 'MentorController@edit');	
	Route::any('mentor/delete/{rec_id}', 'MentorController@delete');

/* routes for Parents Controller  */	
	Route::get('parents/', 'ParentsController@index');
	Route::get('parents/index', 'ParentsController@index');
	Route::get('parents/index/{filter?}/{filtervalue?}', 'ParentsController@index');	
	Route::get('parents/view/{rec_id}', 'ParentsController@view');	
	Route::post('parents/add', 'ParentsController@add');	
	Route::any('parents/edit/{rec_id}', 'ParentsController@edit');	
	Route::any('parents/delete/{rec_id}', 'ParentsController@delete');

/* routes for Permissions Controller  */	
	Route::get('permissions/', 'PermissionsController@index');
	Route::get('permissions/index', 'PermissionsController@index');
	Route::get('permissions/index/{filter?}/{filtervalue?}', 'PermissionsController@index');	
	Route::get('permissions/view/{rec_id}', 'PermissionsController@view');	
	Route::post('permissions/add', 'PermissionsController@add');	
	Route::any('permissions/edit/{rec_id}', 'PermissionsController@edit');	
	Route::any('permissions/delete/{rec_id}', 'PermissionsController@delete');

/* routes for Personaldetails Controller  */	
	Route::get('personaldetails/', 'PersonaldetailsController@index');
	Route::get('personaldetails/index', 'PersonaldetailsController@index');
	Route::get('personaldetails/index/{filter?}/{filtervalue?}', 'PersonaldetailsController@index');	
	Route::get('personaldetails/view/{rec_id}', 'PersonaldetailsController@view');	
	Route::post('personaldetails/add', 'PersonaldetailsController@add');	
	Route::any('personaldetails/edit/{rec_id}', 'PersonaldetailsController@edit');	
	Route::any('personaldetails/delete/{rec_id}', 'PersonaldetailsController@delete');

/* routes for Remarks Controller  */	
	Route::get('remarks/', 'RemarksController@index');
	Route::get('remarks/index', 'RemarksController@index');
	Route::get('remarks/index/{filter?}/{filtervalue?}', 'RemarksController@index');	
	Route::get('remarks/view/{rec_id}', 'RemarksController@view');	
	Route::post('remarks/add', 'RemarksController@add');	
	Route::any('remarks/edit/{rec_id}', 'RemarksController@edit');	
	Route::any('remarks/delete/{rec_id}', 'RemarksController@delete');

/* routes for Roles Controller  */	
	Route::get('roles/', 'RolesController@index');
	Route::get('roles/index', 'RolesController@index');
	Route::get('roles/index/{filter?}/{filtervalue?}', 'RolesController@index');	
	Route::get('roles/view/{rec_id}', 'RolesController@view');	
	Route::post('roles/add', 'RolesController@add');	
	Route::any('roles/edit/{rec_id}', 'RolesController@edit');	
	Route::any('roles/delete/{rec_id}', 'RolesController@delete');

/* routes for Skillset Controller  */	
	Route::get('skillset/', 'SkillsetController@index');
	Route::get('skillset/index', 'SkillsetController@index');
	Route::get('skillset/index/{filter?}/{filtervalue?}', 'SkillsetController@index');	
	Route::get('skillset/view/{rec_id}', 'SkillsetController@view');	
	Route::post('skillset/add', 'SkillsetController@add');	
	Route::any('skillset/edit/{rec_id}', 'SkillsetController@edit');	
	Route::any('skillset/delete/{rec_id}', 'SkillsetController@delete');

/* routes for Students Controller  */	
	Route::get('students/', 'StudentsController@index');
	Route::get('students/index', 'StudentsController@index');
	Route::get('students/index/{filter?}/{filtervalue?}', 'StudentsController@index');	
	Route::get('students/view/{rec_id}', 'StudentsController@view');	
	Route::post('students/add', 'StudentsController@add');	
	Route::any('students/edit/{rec_id}', 'StudentsController@edit');	
	Route::any('students/delete/{rec_id}', 'StudentsController@delete');	
	Route::get('students/my_students', 'StudentsController@my_students');
	Route::get('students/my_students/{filter?}/{filtervalue?}', 'StudentsController@my_students');

/* routes for User Controller  */	
	Route::get('user/', 'UserController@index');
	Route::get('user/index', 'UserController@index');
	Route::get('user/index/{filter?}/{filtervalue?}', 'UserController@index');	
	Route::post('user/importdata', 'UserController@importdata');	
	Route::get('user/view/{rec_id}', 'UserController@view');	
	Route::any('account/edit', 'AccountController@edit');	
	Route::get('account', 'AccountController@index');	
	Route::get('account/currentuserdata', 'AccountController@currentuserdata');	
	Route::post('user/add', 'UserController@add');	
	Route::any('user/edit/{rec_id}', 'UserController@edit');	
	Route::any('user/editfield/{rec_id}', 'UserController@editfield');	
	Route::any('user/delete/{rec_id}', 'UserController@delete');

});

Route::get('home', 'HomeController@index');
	
	Route::post('auth/login', 'AuthController@login');
	Route::get('login', 'AuthController@login')->name('login');
	
	
	Route::get('components_data/student_id_option_list/{arg1?}', 'Components_dataController@student_id_option_list');	
	Route::get('components_data/parent_id_option_list/{arg1?}', 'Components_dataController@parent_id_option_list');	
	Route::get('components_data/mentor_id_option_list/{arg1?}', 'Components_dataController@mentor_id_option_list');	
	Route::get('components_data/role_id_option_list/{arg1?}', 'Components_dataController@role_id_option_list');	
	Route::get('components_data/parent_id_option_list_2/{arg1?}', 'Components_dataController@parent_id_option_list_2');	
	Route::get('components_data/student_id_option_list_2/{arg1?}', 'Components_dataController@student_id_option_list_2');	
	Route::get('components_data/parent_id_option_list_3/{arg1?}', 'Components_dataController@parent_id_option_list_3');	
	Route::get('components_data/mentor_id_option_list_2/{arg1?}', 'Components_dataController@mentor_id_option_list_2');	
	Route::get('components_data/user_username_exist/{arg1?}', 'Components_dataController@user_username_exist');	
	Route::get('components_data/user_email_exist/{arg1?}', 'Components_dataController@user_email_exist');	
	Route::get('components_data/getcount_marks/{arg1?}', 'Components_dataController@getcount_marks');	
	Route::get('components_data/getcount_personaldetails/{arg1?}', 'Components_dataController@getcount_personaldetails');	
	Route::get('components_data/getcount_students/{arg1?}', 'Components_dataController@getcount_students');


/* routes for FileUpload Controller  */	
Route::post('fileuploader/upload/{fieldname}', 'FileUploaderController@upload');
Route::post('fileuploader/s3upload/{fieldname}', 'FileUploaderController@s3upload');
Route::post('fileuploader/remove_temp_file', 'FileUploaderController@remove_temp_file');