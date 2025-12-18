@extends('layouts.app')

@section('title', 'Add Room')
@section('subtitle', 'Create a new room')

@section('content')
<div style="max-width: 600px;">
    <form method="POST" action="{{ route('rooms.store') }}">
        @csrf

        <div class="card-custom" style="padding: 24px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label class="form-label">Room Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Room 101" class="form-input">
                    @error('name')
                        <p style="color: #ef4444; font-size: 14px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Building</label>
                        <input type="text" name="building" value="{{ old('building') }}" placeholder="e.g., Main Building" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Floor</label>
                        <input type="text" name="floor" value="{{ old('floor') }}" placeholder="e.g., 2nd Floor" class="form-input">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label class="form-label">Type *</label>
                        <select name="type" required class="form-input">
                            <option value="lecture" {{ old('type') == 'lecture' ? 'selected' : '' }}>Lecture Room</option>
                            <option value="laboratory" {{ old('type') == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Capacity *</label>
                        <input type="number" name="capacity" value="{{ old('capacity', 40) }}" min="1" required class="form-input">
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <a href="{{ route('rooms.index') }}" class="btn-secondary-custom">Cancel</a>
            <button type="submit" class="btn-primary-custom">Create Room</button>
        </div>
    </form>
</div>
@endsection
