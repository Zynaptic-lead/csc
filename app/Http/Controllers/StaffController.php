<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Support\Facades\Session;

class StaffController extends Controller
{
    public function dashboard()
    {
        $staffSn = Session::get('staff_sn');
        
        \Log::info('Dashboard accessed', [
            'staff_sn' => $staffSn,
            'session_id' => Session::getId()
        ]);
        
        if (!$staffSn) {
            return redirect('/login');
        }

        $staff = Staff::where('SN', $staffSn)->first();
        
        if (!$staff) {
            Session::flush();
            return redirect('/login');
        }

        return view('staff.dashboard', compact('staff'));
    }
}