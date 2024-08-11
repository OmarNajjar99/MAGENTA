<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserNotificationController extends Controller
{
    public function __construct(protected User $user)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $this->user::find($request->user()->id);
        $notifications = $user->notifications;
        $user->unreadNotifications->markAsRead();
        return $this->successResponse(['notifications' => $notifications], 'success');
    }

    public function count(Request $request)
    {
        $user = $this->user::find($request->user()->id);
        return $this->successResponse(['NotificationCount' => $user->unreadNotifications->count()], 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $user = User::find($request->user()->id);
        $user->notifications()->delete();
        return $this->successResponse('Notifications deleted successfully');
    }
}