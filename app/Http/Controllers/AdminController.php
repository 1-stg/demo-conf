<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Status;
use App\Models\Room;
use App\Models\ApplicationStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showAdminApplicationsPage()
    {
        return view('pages.admin.applications');
    }

    public function showAdminUsersPage()
    {
        $users = User::with(['role'])->paginate(3);
        $deleted_users = User::onlyTrashed()->paginate(3);
        return view('pages.admin.users', compact('users', 'deleted_users'));
    }

    public function delete(int $id)
    {
        $user = User::find($id);

        $user->delete();

        return redirect('/admin/users')->with('success', 'Пользователь удалён!');
    }

    public function restore(int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect('/admin/users')->with('success', 'Пользователь восстановлен!');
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
