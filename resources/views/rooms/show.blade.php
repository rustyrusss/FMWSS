@extends('layouts.app')

@section('title', $room->name)
@section('subtitle', 'Room Details')

@section('content')
<div style="display: flex; flex-direction: column; gap: 24px;">
    <!-- Room Info -->
    <div class="card-custom" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <h2 style="font-size: 24px; font-weight: 700; color: #111827; margin: 0;">{{ $room->name }}</h2>
                <p style="color: #6b7280; margin-top: 4px;">{{ $room->building ?? 'No building specified' }} {{ $room->floor ? '• ' . $room->floor : '' }}</p>
            </div>
            <a href="{{ route('rooms.edit', $room) }}" class="btn-secondary-custom">Edit Room</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 24px;">
            <div>
                <p style="font-size: 14px; color: #6b7280; margin: 0;">Type</p>
                <p style="font-size: 16px; font-weight: 500; color: #111827; margin-top: 4px; text-transform: capitalize;">{{ $room->type }}</p>
            </div>
            <div>
                <p style="font-size: 14px; color: #6b7280; margin: 0;">Capacity</p>
                <p style="font-size: 16px; font-weight: 500; color: #111827; margin-top: 4px;">{{ $room->capacity }} students</p>
            </div>
            <div>
                <p style="font-size: 14px; color: #6b7280; margin: 0;">Status</p>
                <p style="margin-top: 4px;">
                    @if($room->is_available)
                        <span class="badge badge-success">Available</span>
                    @else
                        <span class="badge badge-danger">Unavailable</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Schedule -->
    <div class="card-custom" style="padding: 24px;">
        <h3 style="font-size: 18px; font-weight: 600; color: #111827; margin: 0 0 16px 0;">Room Schedule</h3>
        
        @php $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday']; @endphp
        
        <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px;">
            @foreach($days as $day)
                <div>
                    <div style="text-align: center; padding: 8px; background-color: #f1f5f9; border-radius: 8px 8px 0 0;">
                        <span style="font-size: 12px; font-weight: 500; color: #374151; text-transform: uppercase;">{{ substr($day, 0, 3) }}</span>
                    </div>
                    <div style="background-color: #f9fafb; border-radius: 0 0 8px 8px; padding: 8px; min-height: 150px;">
                        @forelse($schedules[$day] ?? [] as $schedule)
                            <div style="padding: 8px; background-color: #dbeafe; border-left: 3px solid #3b82f6; border-radius: 4px; margin-bottom: 8px;">
                                <p style="font-size: 12px; font-weight: 500; color: #111827; margin: 0;">{{ $schedule->teachingAssignment->subject->code }}</p>
                                <p style="font-size: 11px; color: #6b7280; margin: 2px 0 0 0;">{{ date('g:i A', strtotime($schedule->start_time)) }} - {{ date('g:i A', strtotime($schedule->end_time)) }}</p>
                                <p style="font-size: 11px; color: #6b7280; margin: 2px 0 0 0;">{{ $schedule->teachingAssignment->user->name }}</p>
                            </div>
                        @empty
                            <p style="font-size: 11px; color: #9ca3af; text-align: center; padding: 16px 0;">No classes</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <a href="{{ route('rooms.index') }}" style="color: #6b7280; text-decoration: none;">← Back to Rooms</a>
    </div>
</div>
@endsection
