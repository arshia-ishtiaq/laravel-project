<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Desk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->role === 'supervisor') {
            $deskIds = Desk::pluck('id');
        } else {
            $deskIds = $user->desks()->pluck('desks.id');
        }

        $waiting = Chat::with('desk')
            ->whereIn('desk_id', $deskIds)
            ->where('status', 'waiting')
            ->oldest()
            ->get();

        if ($user->role === 'supervisor') {
            $active = Chat::with(['desk', 'agent'])
                ->where('status', 'active')
                ->latest()
                ->get();
        } else {
            $active = Chat::with('desk')
                ->where('agent_id', $user->id)
                ->where('status', 'active')
                ->latest()
                ->get();
        }

        $offline = Chat::with('desk')
            ->whereIn('desk_id', $deskIds)
            ->where('status', 'out_of_hours')
            ->oldest()
            ->get();

        return view('dashboard', compact('waiting', 'active', 'offline', 'user'));
    }
}
