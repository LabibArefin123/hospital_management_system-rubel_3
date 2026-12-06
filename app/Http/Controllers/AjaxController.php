<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    /**
     * Get registered or guest patient information for appointment creation.
     */
    public function appointment(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->hasAnyRole(['admin', 'user']),
            403
        );

        $request->validate([
            'type' => ['required', 'in:user,appointment'],
            'id'   => ['required', 'integer', 'min:1'],
        ]);

        $type = $request->type;
        $id = $request->id;

        if ($type === 'user') {
            $patient = User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'user');
                })
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'type'   => 'user',
                    'id'     => $patient->id,
                    'name'   => $patient->name,
                    'email'  => $patient->email,
                    'phone'  => $patient->phone,
                    'age'    => $patient->age,
                    'gender' => $patient->gender,
                    'avatar' => $patient->profile_picture
                        ? asset($patient->profile_picture)
                        : asset('uploads/images/default.jpg'),
                ],
            ]);
        }

        if ($type === 'appointment') {
            $patient = Appointment::query()
                ->whereNull('user_id')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'type'   => 'guest',
                    'id'     => $patient->id,
                    'name'   => $patient->name,
                    'email'  => $patient->email,
                    'phone'  => $patient->phone,
                    'age'    => $patient->age,
                    'gender' => $patient->gender,
                    'avatar' => asset('uploads/images/default.jpg'),
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Patient not found.',
        ], 404);
    }
}
