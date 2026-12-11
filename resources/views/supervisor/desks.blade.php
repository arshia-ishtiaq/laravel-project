@extends('layouts.agent')

@section('title', 'Manage Desks – Stoneacre Live Chat')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem;">
    <h1 style="margin:0;">Desk Assignments</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
</div>

@foreach($desks as $desk)
    @php
        $assigned       = $desk->users;
        $assignedIds    = $assigned->pluck('id');
        $available      = $agents->filter(fn($a) => !$assignedIds->contains($a->id));
    @endphp

    <div class="card">
        <div class="card-header">
            {{ $desk->name }} desk
            <span class="text-muted" style="font-weight:400; font-size:.8rem;">{{ $assigned->count() }} {{ Str::plural('agent', $assigned->count()) }}</span>
        </div>

        @if($assigned->isEmpty())
            <div class="empty">No agents assigned.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assigned as $agent)
                    <tr>
                        <td>{{ $agent->name }}</td>
                        <td class="text-muted">{{ $agent->email }}</td>
                        <td style="text-align:right;">
                            <form method="POST" action="{{ route('supervisor.desks.remove', [$desk, $agent]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Remove {{ $agent->name }} from {{ $desk->name }}?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($available->isNotEmpty())
            <div style="padding: .75rem 1.25rem; border-top: 1px solid #f3f4f6; display:flex; gap:.5rem; align-items:center;">
                <form method="POST" action="{{ route('supervisor.desks.assign', $desk) }}" style="display:flex; gap:.5rem; flex:1;">
                    @csrf
                    <select name="user_id" style="flex:1;" required>
                        <option value="" disabled selected>Add an agent…</option>
                        @foreach($available as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </form>
            </div>
        @else
            <div style="padding:.6rem 1.25rem; border-top:1px solid #f3f4f6;" class="text-muted">
                All agents are assigned to this desk.
            </div>
        @endif
    </div>
@endforeach
@endsection
