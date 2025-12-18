@extends('layouts.app')

@section('title', 'Edit Room')
@section('subtitle', $room->name)

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('rooms.update', $room) }}">
        @csrf
        @method('PUT')

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label class="form-label">Room Name *</label>
                    <input type="text" name="name" value="{{ old('name', $room->name) }}" required class="form-input">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Building</label>
                        <input type="text" name="building" value="{{ old('building', $room->building) }}" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Floor</label>
                        <input type="text" name="floor" value="{{ old('floor', $room->floor) }}" class="form-input">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Type *</label>
                        <select name="type" required class="form-input">
                            <option value="lecture" {{ old('type', $room->type) == 'lecture' ? 'selected' : '' }}>Lecture Room</option>
                            <option value="laboratory" {{ old('type', $room->type) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="both" {{ old('type', $room->type) == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Capacity *</label>
                        <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required class="form-input">
                    </div>
                </div>

                <div>
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $room->is_available) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span style="font-size: 14px; color: #374151;">Room is available for scheduling</span>
                    </label>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('rooms.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Update Room</button>
        </div>
    </form>
</div>
@endsection
