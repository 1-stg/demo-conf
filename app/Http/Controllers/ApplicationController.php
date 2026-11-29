<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Room;
use App\Models\Status;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function showProfilePage()
    {
        $applications = auth()->user()
            ->applications()
            ->with(['room', 'payment', 'status', 'review'])
            ->latest('id')
            ->get();

        return view('pages.application.profile', compact('applications'));
    }

    public function showApplicationCreateForm($room_id = 0)
    {
        $rooms = Room::pluck('name', 'id')->all();
        $payments = Payment::pluck('name', 'id')->all();
        $statuses = Status::pluck('name', 'id')->all();

        return view('pages.application.applicationCreate', compact('rooms', 'payments', 'statuses', 'room_id'));
    }

    public function createApplication(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'conf_start' => 'required|date',
            'payment_id' => 'required|exists:payments,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Application::create($data);

        return redirect('/profile')->with('success', 'Вы успешно создали заявку');
    }

    public function createComment(Request $request)
    {
        $data = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'text' => 'required|string|max:1000',
        ]);

        Review::create($data);

        return redirect('/profile')->with('success', 'Вы успешно оставили комментарий.');
    }
}
