@csrf

@foreach (['title' => 'text', 'location' => 'text', 'event_date' => 'date', 'seats' => 'number'] as $field => $type)
    <div class="mb-3">
        <label class="form-label">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
        <input type="{{ $type }}" name="{{ $field }}" class="form-control"
               value="{{ old($field, $field === 'event_date' ? $event->event_date?->format('Y-m-d') : $event->$field) }}">
        @error($field) <div class="text-danger">{{ $message }}</div> @enderror
    </div>
@endforeach

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $event->description) }}</textarea>
    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $event->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<button class="btn btn-success">Save</button>