@extends('layouts.app')

@section('title', 'Notifications')
@section('subtitle', 'View your notifications')

@section('content')
<div style="max-width: 800px;">
    <!-- Header Actions -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
            @if($unreadCount > 0)
                <span class="badge badge-primary">{{ $unreadCount }} unread</span>
            @endif
        </div>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    <!-- Notifications List -->
    <div class="card">
        @forelse($notifications ?? [] as $notification)
            @php
                $typeStyles = [
                    'success' => ['bg' => '#ecfdf5', 'border' => '#10b981', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'error' => ['bg' => '#fef2f2', 'border' => '#ef4444', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'warning' => ['bg' => '#fffbeb', 'border' => '#f59e0b', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    'info' => ['bg' => '#eff6ff', 'border' => '#3b82f6', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
                $style = $typeStyles[$notification->type] ?? $typeStyles['info'];
            @endphp
            <div style="display: flex; align-items: start; gap: 16px; padding: 20px 24px; border-bottom: 1px solid #f1f5f9; {{ !$notification->is_read ? 'background: ' . $style['bg'] . ';' : '' }}">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: {{ $style['bg'] }}; border: 2px solid {{ $style['border'] }}; display: flex; align-items: center; justify-content: center; color: {{ $style['border'] }}; flex-shrink: 0;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $style['icon'] }}"></path>
                    </svg>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 16px;">
                        <div>
                            <p style="font-weight: 600; color: #0f172a; margin: 0 0 4px 0;">{{ $notification->title }}</p>
                            <p style="font-size: 14px; color: #475569; margin: 0; line-height: 1.5;">{{ $notification->message }}</p>
                        </div>
                        @if(!$notification->is_read)
                            <span style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; flex-shrink: 0;"></span>
                        @endif
                    </div>
                    <div style="display: flex; align-items: center; gap: 16px; margin-top: 12px;">
                        <span style="font-size: 12px; color: #94a3b8;">{{ $notification->created_at->diffForHumans() }}</span>
                        @if($notification->link)
                            <a href="{{ $notification->link }}" style="font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 500;">View details →</a>
                        @endif
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="font-size: 13px; color: #64748b; background: none; border: none; cursor: pointer; text-decoration: underline;">Mark as read</button>
                            </form>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 8px; background: none; border: none; color: #94a3b8; cursor: pointer; border-radius: 8px; transition: all 0.2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#ef4444';" onmouseout="this.style.background='none'; this.style.color='#94a3b8';">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </form>
            </div>
        @empty
            <div class="empty-state" style="padding: 60px 24px;">
                <div class="empty-state-icon">
                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                </div>
                <div class="empty-state-title">No notifications</div>
                <div class="empty-state-text">You're all caught up! Check back later for updates.</div>
            </div>
        @endforelse
    </div>

    @if(method_exists($notifications ?? collect(), 'hasPages') && $notifications->hasPages())
        <div class="pagination">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection