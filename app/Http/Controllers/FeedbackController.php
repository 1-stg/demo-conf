<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;


class FeedbackController extends Controller
{
    public function showFeedbackForm()
    {
        return view('pages.feedback.feedbackCreate');
    }

    public function createFeedback(Request $request)
    {
        // phpinfo();
        // var_dump($request->file('file'));
        // die;

        $data = $request->validate([
            'email' => 'required|email',
            'text' => 'required|string|max:2500',
            'file' => 'nullable|file|max:5000|mimes:png,jpg,jpeg,webp,gif',
        ]);



        $data['file'] = null;

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('feedback', 'public');
        }

        Feedback::create($data);

        return redirect('/feedback')->with('success', 'Вы успешно оставили сообщение');
    }
}
