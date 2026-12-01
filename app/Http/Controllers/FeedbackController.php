<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use Illuminate\Http\Request;
use App\Models\Feedback;


class FeedbackController extends Controller
{
    public function showFeedbackForm()
    {
        return view('pages.feedback.feedbackCreate');
    }

    public function createFeedback(StoreContactRequest $request)
    {
        $data = $request->validated();

        $data['file'] = null;

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('feedback', 'public');
        }

        Feedback::create($data);

        return redirect('/feedback')->with('success', 'Вы успешно оставили сообщение');
    }
}
