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

        if($request->has('staff_id')){
            
            $rawStaffId = $request->query('staff_id');
            $newStaffId = filled($rawStaffId) ? (int) $rawStaffId : null;
            session(['selected.staff_id' => $newStaffId]);
        }
        
        $isStaffOrAdmin = BookingAuth::isStaffOrAdmin();
        $sessionData = $calendarService->getConditionsFromSession();
        $staffId = $sessionData['selectedStaffId'] ?? null;
        $calendarData = $calendarService->getReservedData($isStaffOrAdmin, $staffId);

        $skeleton = $calendarService->getCalendarSkeleton($request);
        $sessionData = $calendarService->getConditionsFromSession();
        $calendarData = $calendarService->getReservedData($isStaffOrAdmin,$staffId);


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
            'selectedStaffId' => $sessionData['selectedStaff'],
            'staff_s' => $staff_s,   
            ]);

    }
    


}
