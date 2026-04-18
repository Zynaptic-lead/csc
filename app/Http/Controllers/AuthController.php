<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (Session::has('staff_sn')) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'psn' => 'required|string',
            'login_option' => 'required|in:surname,phone',
            'login_value' => 'required|string'
        ]);

        // Find staff based on login option
        if ($request->login_option === 'surname') {
            $staff = Staff::where('PSN', $request->psn)
                          ->where('NAME', 'like', $request->login_value . '%')
                          ->first();
        } else {
            $staff = Staff::where('PSN', $request->psn)
                          ->where('GSM_NO', $request->login_value)
                          ->first();
        }

        if (!$staff) {
            Log::warning('Login failed', ['psn' => $request->psn]);
            return back()->with('error', 'Invalid PSN or credentials')->withInput();
        }

        // Clear old session and set new
        Session::flush();
        Session::regenerate();
        Session::put('staff_sn', $staff->SN);
        Session::put('staff_name', $staff->NAME);
        Session::put('staff_psn', $staff->PSN);
        Session::put('staff_mda', $staff->MDA);
        Session::save();

        Log::info('Login successful', [
            'staff_sn' => $staff->SN,
            'staff_name' => $staff->NAME,
            'session_id' => Session::getId()
        ]);

        // Redirect based on profile completion
        if (!$staff->is_profile_complete) {
            return redirect('/profile-setup')->with('info', 'Please complete your profile to continue.');
        }

        return redirect('/dashboard')->with('success', 'Welcome back, ' . $staff->NAME . '!');
    }

    public function showProfileSetup()
    {
        $staffSn = Session::get('staff_sn');
        
        if (!$staffSn) {
            return redirect('/login')->with('error', 'Please login first.');
        }
        
        $staff = Staff::where('SN', $staffSn)->first();
        
        if (!$staff) {
            Session::flush();
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }
        
        // If profile already complete, redirect to dashboard
        if ($staff->is_profile_complete) {
            return redirect('/dashboard')->with('info', 'Your profile is already complete.');
        }
        
        return view('auth.profile-setup', compact('staff'));
    }

    public function updateProfile(Request $request)
    {
        $staffSn = Session::get('staff_sn');
        
        if (!$staffSn) {
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }

        $request->validate([
            'has_disability' => 'required|in:yes,no',
            'disability_description' => 'required_if:has_disability,yes|nullable|string|max:500',
            'passport' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $staff = Staff::where('SN', $staffSn)->first();
        
        if (!$staff) {
            Session::flush();
            return redirect('/login')->with('error', 'Staff not found. Please login again.');
        }

        // Handle passport upload
        if ($request->hasFile('passport')) {
            $uploadPath = public_path('uploads/passports');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            // Delete old passport if exists
            if ($staff->passport && file_exists(public_path($staff->passport))) {
                @unlink(public_path($staff->passport));
            }
            
            $file = $request->file('passport');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9]/', '_', $staff->PSN) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $staff->passport = 'uploads/passports/' . $filename;
        }

        // Update staff profile
        $staff->has_disability = $request->has_disability === 'yes' ? 1 : 0;
        $staff->disability_description = $request->has_disability === 'yes' ? $request->disability_description : null;
        $staff->is_profile_complete = 1;
        $staff->profile_completed_at = now();
        $staff->save();

        // Update session
        Session::put('staff_name', $staff->NAME);
        Session::save();

        Log::info('Profile updated', ['staff_sn' => $staff->SN]);

        return redirect('/dashboard')->with('success', 'Profile completed successfully!');
    }

    public function dashboard()
    {
        $staffSn = Session::get('staff_sn');
        
        if (!$staffSn) {
            return redirect('/login')->with('error', 'Please login to continue.');
        }

        $staff = Staff::where('SN', $staffSn)->first();
        
        if (!$staff) {
            Session::flush();
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }
        
        if (!$staff->is_profile_complete) {
            return redirect('/profile-setup')->with('info', 'Please complete your profile first.');
        }

        return view('staff.dashboard', compact('staff'));
    }

    public function logout()
    {
        $staffName = Session::get('staff_name');
        Log::info('Logout', ['staff_name' => $staffName]);
        
        Session::flush();
        Session::regenerate();
        
        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}