<?php

use Illuminate\Support\Facades\Route;
use App\Models\Appointment;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\Admin\AdminCalendarController;
use App\Http\Controllers\Admin\AdminCreateReservationController;


//home画面へ遷移
Route::get('/home',[AuthController::class,'backHome'])->name('home');
//homeでのスタイリスト紹介リンク
Route::get('/home/staff',[StaffController::class, 'introduce'])->name('home.staff');
//メニュー(service)画面表示
Route::get('/menu/services',[ServiceController::class,'index'])->name('menu.services.index');
//メニュー選択のsession保存
Route::post('/menu/services/post', [AppointmentController::class,'postServise'])->name('menu.services.session');
//スタッフの指名画面
Route::get('/menu/services/staff',[StaffController::class,'index'])->name('menu.staff.index');
//スタッフの指名のsession保存
Route::post('/menu/services/staff/post', [AppointmentController::class,'postStaff'])->name('menu.staff.session');
//予約日時選択画面
Route::get('/customer/appoint', [AppointmentController::class,'index'])->name('appointments.index');
//予約日時選択をsession保存
Route::post('/customer/datetime/post', [AppointmentController::class,'postDateTime'])->name('appointments.index.session');

//ユーザーログイン状態での予約キャンセル実行
Route::put('/customer/appoint/{appointment}/cancel',[AppointmentController::class,'cancel'])->name('appointments.cancel');
//ユーザーログイン状態でのキャンセル済み予約画面遷移
Route::get('/customer/appoint/cancel/index',[AuthController::class, 'cancelledReservation'])->name('appointments.cancel.index');


//一般ユーザー登録画面へ
Route::get('/signup/create', [UserController::class,'create'])->name('user.signup');
//一般ユーザー登録
Route::post('/signup/store', [UserController::class,'store'])->name('user.store');
//既存一般ユーザーログイン画面へ
Route::get('/login', [AuthController::class,'index'])->name('login');
//既存一般ユーザーログイン実行
Route::post('/login', [AuthController::class,'login'])->name('user.login.act');
//既存一般ユーザーログアウト実行
Route::post('/logout', [AuthController::class,'logout'])->name('user.logout');


//既存ユーザーマイページ画面
Route::get('/mypage', [AuthController::class,'mypage'])->name('user.mypage');


//日時選択実行から予約確認画面へ
Route::get('/customer/appoint/confirm', [AppointmentController::class,'confirm'])->name('appointments.confirm');
//予約確認画面から予約確定へ
Route::post('/customer/appoint/post', [AppointmentController::class,'store'])->name('appointments.store');

//Admin側
//adminのトップページ
Route::get('/admin/dashboard',[AdminDashboardController::class,'dashboard'])->name('admin.dashboard')->middleware('staff_or_admin');
//ログイン画面遷移
Route::get('/admin/login',[LoginController::class,'index'])->name('admin.login');
//login実施
Route::post('/admin/login/post',[LoginController::class, 'login'])->name('admin.login.post');
//logout実施
Route::post('/admin/logout',[LoginController::class, 'logout'])->name('admin.logout');
//施術メニュー画面
Route::get('/admin/menus',[AdminMenuController::class,'index'])->name('admin.nav.menus.index')->middleware('staff_or_admin');
//施術メニュー新規作成画面へ遷移
Route::get('/admin/menus/create',[AdminMenuController::class,'create'])->name('admin.menu.create')->middleware('admin_only');
//施術メニュー新規作成
Route::post('/admin/menus/create/store',[AdminMenuController::class,'store'])->name('admin.menu.create.store')->middleware('admin_only');
//非表示にするルート
Route::post('/admin/menus/{menu}/archive',[AdminMenuController::class,'archive'])->name('admin.menu.archive')->middleware('admin_only');
//再表示にするルート
Route::post('/admin/menus/{archivedMenu}/unarchive',[AdminMenuController::class,'unarchive'])->name('admin.menu.unarchive')->middleware('admin_only');
//非表示のメニューへの遷移
Route::get('/admin/menus/archived_menu',[AdminMenuController::class ,'archivedMenu'])->name('admin.archived.menu')->middleware('admin_only');

//管理者用スタッフ表示
Route::get('/admin/staff/index',[AdminStaffController::class, 'index'])->name('admin.staff.index')->middleware('staff_or_admin');
//スタッフ編集遷移
Route::get('/admin/staff/{staff}/edit',[AdminStaffController::class, 'edit'])->name('admin.staff.edit')->middleware('admin_only');
//スタッフ編集完了
Route::put('/admin/staff/{staff}/update',[AdminStaffController::class, 'update'])->name('admin.staff.update')->middleware('admin_only');
//スタッフ追加画面
Route::get('/admin/staff/create',[AdminStaffController::class , 'create'])->name('admin.staff.create')->middleware('admin_only');
//スタッフstore処理
Route::post('/admin/staff/store',[AdminStaffController::class ,'store'])->name('admin.staff.store')->middleware('admin_only');
//スタッフの勤務状況処理
Route::patch('/admin/staff/{staff}/updateStatus',[AdminStaffController::class ,'updateStatus'])->name('admin.staff.updateStatus')->middleware('admin_only');
//管理者用カレンダー表示
Route::get('/admin/reservation/index',[AdminCalendarController::class ,'index'])->name('admin.calendar.index')->middleware('staff_or_admin');
//管理者による予約作成画面遷移
Route::get('/admin/reservation/create', [AdminCreateReservationController::class ,'create'])->name('admin.create.reservation')->middleware('staff_or_admin');
//管理者による予約作成
Route::post('/admin/reservation/store',[AdminCreateReservationController::class ,'store'])->name('admin.store.reservation')->middleware('staff_or_admin');
//管理者による予約編集
Route::get('/admin/appointment/{appointment}/edit',[AdminCreateReservationController::class ,'edit'])->name('admin.edit.reservation')->middleware('staff_or_admin');
//管理者による予約編集後アップデート
Route::patch('/admin/appointment/{appointment}/update',[AdminCreateReservationController::class ,'update'])->name('admin.update.reservation')->middleware('staff_or_admin');
