<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Spm;
use App\Models\Employee;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function onboarding1()
    {
        return view('onboarding1');
    }

    public function onboarding2()
    {
        return view('onboarding2');
    }

    public function login()
    {
        return view('login');
    }

    public function selectType()
    {
        return view('select_type');
    }

    public function spmDetails()
    {
        return view('spm_details');
    }

    public function uploadDocuments()
    {
        return view('upload_documents');
    }

    public function spmList()
    {
        // Get SPM data from database
        $spms = Spm::with('employee')->get();

        return view('spm_list', compact('spms'));
    }

    public function history()
    {
        return view('history');
    }

    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'position' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // For demo purposes, we'll store in session
        // In a real app, you'd update the user model
        session([
            'user_name' => $request->name,
            'user_email' => $request->email,
            'user_position' => $request->position,
        ]);

        // Handle profile photo upload if provided
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profile_photos', 'public');
            session(['user_photo' => $photoPath]);
        }

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    public function updateNotifications(Request $request)
    {
        // Validate the request
        $request->validate([
            'upcoming_spm' => 'nullable|boolean',
            'deadline_spm' => 'nullable|boolean',
            'status_spm' => 'nullable|boolean',
            'email_notifications' => 'nullable|boolean',
            'push_notifications' => 'nullable|boolean',
        ]);

        // Store notification preferences in session
        session([
            'notifications' => [
                'upcoming_spm' => $request->boolean('upcoming_spm'),
                'deadline_spm' => $request->boolean('deadline_spm'),
                'status_spm' => $request->boolean('status_spm'),
                'email_notifications' => $request->boolean('email_notifications'),
                'push_notifications' => $request->boolean('push_notifications'),
            ]
        ]);

        return redirect()->route('profile')->with('success', 'Pengaturan notifikasi berhasil diperbarui!');
    }

    public function register()
    {
        return view('register');
    }

    public function createSpm($type)
    {
        // Validate SPM type
        $validTypes = ['pendidikan', 'kesehatan', 'pekerjaan_umum', 'sosial', 'perumahan', 'ketertiban'];

        if (!in_array($type, $validTypes)) {
            abort(404, 'Tipe SPM tidak valid');
        }

        return view('spm_create', compact('type'));
    }
}
