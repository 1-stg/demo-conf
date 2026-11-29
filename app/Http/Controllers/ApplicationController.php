<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Room;
use App\Models\Status;

class ApplicationController extends Controller
{
    public function showProfilePage()
    {
        $applications = auth()->user()->applications;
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
            'room_id' => 'required',
            'conf_start' => 'required',
            'payment_id' => 'required',
            'user_id' => 'required',
        ]);

        Application::create($data);

        return redirect('/profile')->with('success', 'Вы успешно создали заявку');
    }


    public function createComment(Request $request)
    {
        $data = $request->validate([
            'application_id' => 'required',
            'text' => 'required',
        ]);

        Review::create($data);

        return redirect('/profile')->with('success', 'Вы успешно оставили комментарий.');
    }
}
