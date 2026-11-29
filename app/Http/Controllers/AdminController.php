<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Status;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showAdminPage()
    {
        $statuses = Status::pluck('name', 'id')->all();
        $applications = Application::with(['room', 'payment', 'status', 'review', 'user'])->get();
        return view('pages.admin.admin', compact('applications', 'statuses'));
    }

    public function switchStatus(Request $request) {
        $data = $request->validate([
            'application_id' => 'required',
            'status_id' => 'required',
        ]);

        $application = Application::findOrFail($data['application_id']);
        $application->status_id = $data['status_id'];

        $application->save();

        return redirect('/admin')->with('success', 'Вы успешно изменили статус заявки.');
    }
}
