<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('service');

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        $appointments = $query->paginate(15);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function destroy($id)
    {
        Appointment::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Appointment berhasil dihapus.');
    }
}
