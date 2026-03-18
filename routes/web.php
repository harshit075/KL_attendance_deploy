<?php

require_once __DIR__ . '/../app/Router.php';

// Auth Routes
Router::get('/', 'AuthController@loginForm');
Router::get('/login', 'AuthController@loginForm');
Router::post('/login', 'AuthController@login');
Router::get('/logout', 'AuthController@logout');

// Admin Routes (Group protected by middleware in controllers)
Router::get('/admin/dashboard', 'AdminController@dashboard');
Router::get('/admin/employees', 'AdminController@employees');
Router::post('/admin/employees/add', 'AdminController@addEmployee');
Router::post('/admin/employees/update', 'AdminController@updateEmployee');
Router::post('/admin/employees/password', 'AdminController@changePassword');
Router::post('/admin/employees/delete', 'AdminController@deleteEmployee');
Router::get('/admin/departments', 'AdminController@departments');
Router::post('/admin/departments/add', 'AdminController@addDepartment');
Router::get('/admin/attendance', 'AdminController@attendance');
Router::post('/admin/attendance/update', 'AdminController@updateAttendance');
Router::get('/admin/attendance/export', 'AdminController@exportAttendance');
Router::get('/admin/attendance/logs', 'AdminController@attendanceLogs');
Router::get('/admin/requests', 'AdminController@correctionRequests');
Router::post('/admin/requests/action', 'AdminController@actionRequest');
Router::get('/admin/leaves', 'AdminController@leaveRequests');
Router::post('/admin/leaves/action', 'AdminController@actionLeaveRequest');
Router::get('/admin/profile-requests', 'AdminController@profileRequests');
Router::post('/admin/profile-requests/action', 'AdminController@actionProfileRequest');
Router::get('/admin/reports', 'AdminController@reports');
Router::post('/admin/reports/generate', 'AdminController@generateReport');
Router::get('/admin/settings', 'AdminController@settings');
Router::post('/admin/settings/update', 'AdminController@updateSettings');

Router::get('/admin/wfh-requests', 'AdminController@wfhRequests');
Router::post('/admin/wfh-requests/action', 'AdminController@actionWfhRequest');

Router::get('/admin/holidays', 'AdminController@holidays');
Router::post('/admin/holidays/add', 'AdminController@addHoliday');
Router::post('/admin/holidays/delete', 'AdminController@deleteHoliday');

Router::get('/admin/announcements', 'AdminController@announcements');
Router::post('/admin/announcements/add', 'AdminController@addAnnouncement');
Router::post('/admin/announcements/toggle', 'AdminController@toggleAnnouncement');
Router::post('/admin/announcements/delete', 'AdminController@deleteAnnouncement');

// Employee Routes
Router::get('/employee/dashboard', 'EmployeeController@dashboard');
Router::post('/employee/attendance/checkin', 'EmployeeController@checkIn');
Router::post('/employee/attendance/checkout', 'EmployeeController@checkOut');
Router::get('/employee/attendance/history', 'EmployeeController@history');
Router::get('/employee/attendance/logs', 'EmployeeController@attendanceLogs');
Router::get('/employee/leaves', 'EmployeeController@leaves');
Router::post('/employee/leaves/apply', 'EmployeeController@applyLeave');
Router::get('/employee/wfh', 'EmployeeController@wfh');
Router::post('/employee/wfh/apply', 'EmployeeController@applyWfh');
Router::post('/employee/requests/add', 'EmployeeController@requestCorrection');
Router::get('/employee/profile', 'EmployeeController@profile');
Router::post('/employee/profile/request', 'EmployeeController@requestProfileUpdate');

Router::dispatch();
