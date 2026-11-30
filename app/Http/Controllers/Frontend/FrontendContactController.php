<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Contact;

class FrontendContactController extends Controller
{
    public function contact()
    {
        $doctors = Doctor::orderBy('speciality', 'asc')->get();
        $services = Service::orderBy('title', 'asc')->get();

        return view(
            'frontend.contact_page.contact',
            compact('doctors', 'services')
        );
    }

    public function contact_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:contacts,name',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'department' => 'nullable|string',
            'service' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request) {
                Contact::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'department' => $request->department,
                    'service' => $request->service,
                    'message' => $request->message,
                ]);
            });

            return back()->with(
                'success',
                'Message sent successfully!'
            );
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Something went wrong! Please try again.',
                ]);
        }
    }
}
