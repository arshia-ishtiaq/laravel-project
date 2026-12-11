@extends('layouts.agent')

@section('title', 'Dashboard – Stoneacre Live Chat')

@section('content')
<h1>
    @if($user->role === 'supervisor')
        All Desks Overview
    @else
        My Queue
    @endif
</h1>

{{-- Waiting queue --}}
<div class="card">
    <div class="card-header">
        Waiting
        @if($waiting->count())
            <span class="count">{{ $waiting->count() }}</span>
        @endif
    </div>
    @if($waiting->isEmpty())
        <div class="empty">No customers waiting.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Desk</th>
                    <th>Customer</th>
                    <th>Waiting</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($waiting as $chat)
                <tr>
                    <td><span class="badge badge-desk">{{ $chat->desk->name }}</span></td>
                    <td>
                        {{ $chat->customer_name ?? 'Visitor' }}
                        @if($chat->customer_email)
                            <div class="text-muted">{{ $chat->customer_email }}</div>
                        @endif
                    </td>
                    <td class="text-muted">{{ $chat->created_at->diffForHumans() }}</td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('agent.chat.accept', $chat) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Accept</button>
                        </form>
                        <a href="{{ route('agent.chat.show', $chat) }}" class="btn btn-secondary btn-sm">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- Active chats --}}
<div class="card">
    <div class="card-header">
        Active Chats
        @if($active->count())
            <span class="count" style="background:#065f46;">{{ $active->count() }}</span>
        @endif
    </div>
    @if($active->isEmpty())
        <div class="empty">No active chats.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Desk</th>
                    <th>Customer</th>
                    @if($user->role === 'supervisor') <th>Agent</th> @endif
                    <th>Started</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($active as $chat)
                <tr>
                    <td><span class="badge badge-desk">{{ $chat->desk->name }}</span></td>
                    <td>
                        {{ $chat->customer_name ?? 'Visitor' }}
                        @if($chat->customer_email)
                            <div class="text-muted">{{ $chat->customer_email }}</div>
                        @endif
                    </td>
                    @if($user->role === 'supervisor')
                        <td class="text-muted">{{ $chat->agent?->name ?? '—' }}</td>
                    @endif
                    <td class="text-muted">{{ $chat->created_at->diffForHumans() }}</td>
                    <td style="text-align:right;">
                        <a href="{{ route('agent.chat.show', $chat) }}" class="btn btn-primary btn-sm">Open</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
{{-- Offline messages --}}
<div class="card">
    <div class="card-header">
        Offline Messages
        @php $pendingCount = $offline->where('replied', false)->count(); @endphp
        @if($pendingCount)
            <span class="count" style="background:#92400e;">{{ $pendingCount }} pending</span>
        @elseif($offline->count())
            <span class="count" style="background:#065f46;">All replied</span>
        @endif
    </div>
    @if($offline->isEmpty())
        <div class="empty">No offline messages.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Desk</th>
                    <th>Customer</th>
                    <th>Message</th>
                    <th>Received</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($offline as $chat)
                @php $message = $chat->messages()->where('sender_type', 'customer')->first(); @endphp
                <tr>
                    <td><span class="badge badge-desk">{{ $chat->desk->name }}</span></td>
                    <td>
                        {{ $chat->customer_name ?? '—' }}
                        @if($chat->customer_email)
                            <div class="text-muted">{{ $chat->customer_email }}</div>
                        @endif
                    </td>
                    <td style="max-width:260px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:260px;font-size:13px;">
                            {{ $message?->message ?? '—' }}
                        </div>
                    </td>
                    <td class="text-muted">{{ $chat->created_at->diffForHumans() }}</td>
                    <td style="text-align:right;">
                        @if($chat->replied)
                            <span class="badge" style="background:#d1fae5;color:#065f46;margin-right:6px;">Replied</span>
                        @else
                            <span class="badge" style="background:#fef3c7;color:#92400e;margin-right:6px;">Pending</span>
                        @endif
                        <form method="POST" action="{{ route('agent.offline.replied', $chat) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                {{ $chat->replied ? 'Mark Pending' : 'Mark Replied' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
