<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Status;
use App\Models\Room;
use App\Models\ApplicationStatusHistory;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showAdminPage(Request $request)
    {
        $statuses = Status::pluck('name', 'id')->all();
        $rooms = Room::pluck('name', 'id')->all();
        $payments = Payment::pluck('name', 'id')->all();

        $query = Application::with(['room', 'payment', 'status', 'review', 'user']);

        if ($request->filled('search')) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->filled('payment_id')) {
            $query->where('payment_id', $request->payment_id);
        }

        if ($request->sort === 'date_asc') {
            $query->orderBy('conf_start', 'desc');
        } elseif ($request->sort === 'date_desc') {
            $query->orderBy('conf_start', 'asc');
        } else {
            $query->latest('conf_start');
        }

        $applications = $query->paginate(3)->withQueryString();

        return view('pages.admin.admin', compact('applications', 'statuses', 'rooms', 'payments'));
    }


    public function switchStatus(Request $request)
    {
        $data = $request->validate([
            'application_id' => 'required',
            'status_id' => 'required',
        ]);
        
        $application = Application::findOrFail($data['application_id']);
        $application->status_id = $data['status_id'];
        
        $application->save();

        ApplicationStatusHistory::create($data);

        return redirect('/admin')->with('success', 'Вы успешно изменили статус заявки.');
    }
}
