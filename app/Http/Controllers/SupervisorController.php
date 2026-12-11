<?php

namespace App\Http\Controllers;

use App\Models\Desk;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupervisorController extends Controller
{
    public function desks(): View
    {
        abort_if(auth()->user()->role !== 'supervisor', 403, 'Supervisor access required.');

        $desks = Desk::with('users')->get();
        $agents = User::where('role', 'agent')->orderBy('name')->get();

        return view('supervisor.desks', compact('desks', 'agents'));
    }

    public function assignAgent(Request $request, Desk $desk): RedirectResponse
    {
        abort_if(auth()->user()->role !== 'supervisor', 403);

        $request->validate(['user_id' => ['required', 'exists:users,id']]);

        $agent = User::findOrFail($request->user_id);
        abort_if($agent->role !== 'agent', 422, 'Only agents can be assigned to desks.');

        $desk->users()->syncWithoutDetaching([$agent->id]);

        return back()->with('success', "{$agent->name} assigned to {$desk->name}.");
    }

    public function removeAgent(Desk $desk, User $user): RedirectResponse
    {
        abort_if(auth()->user()->role !== 'supervisor', 403);

        $desk->users()->detach($user->id);

        return back()->with('success', "{$user->name} removed from {$desk->name}.");
    }
}
