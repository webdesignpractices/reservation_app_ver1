<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\StaffController;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\StoreDatetimeRequest;
use App\Enums\StaffStatus;
use App\Services\BookingAuth;
use Illuminate\Support\Facades\Session;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Http\Controllers\Auth;
use App\Services\CalendarService;

class AdminCalendarController extends Controller
{
    public function index(Request $request ,CalendarService $calendarService){

                   
        $rawStaffId = $request->query('staff_id');
        $staffId = filled($rawStaffId) && is_numeric($rawStaffId) ? (int) $rawStaffId : null;
        
        $isStaffOrAdmin = BookingAuth::isStaffOrAdmin();
        $skeleton = $calendarService->getCalendarSkeleton($request);
        $sessionData = $calendarService->getConditionsFromSession();

        $selectedStaff = $staffId ? Staff::find($staffId) : null;

        $calendarData = $calendarService->getReservedData($isStaffOrAdmin, $staffId);

        $staff_s = Staff::where('status',StaffStatus::Active)->get();


        return view('admin.menu.calendar',[
            'timeLists' => $skeleton['timeLists'],
            'days' => $skeleton['days'],
            'prevWeek' => $skeleton['prevWeek'],
            'nextWeek' => $skeleton['nextWeek'],
            'isStaffOrAdmin' => $skeleton['isStaffOrAdmin'],
            'selectedServices' => $sessionData['selectedServices'],
            'selectedStaff' => $sessionData['selectedStaff'],            
            'calendarData' => $calendarData, 
            'selectedStaffId' => $staffId,
            'staff_s' => $staff_s,   
            ]);

    }
    


}
