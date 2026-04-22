@php $old = fn($f, $d=null) => old($f, $course?->$f ?? $d); @endphp

<div class="bg-slate-800 border border-slate-700 rounded-xl p-5 space-y-4">
    <h3 class="font-semibold text-slate-300 text-sm uppercase tracking-wide">Basic Info</h3>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-1">Course Title *</label>
        <input type="text" name="title" value="{{ $old('title') }}" required
               class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Category *</label>
            <select name="category_id" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                <option value="">Select category</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Level *</label>
            <select name="level" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
                @foreach(['beginner','intermediate','advanced'] as $l)
                <option value="{{ $l }}" {{ $old('level') === $l ? 'selected' : '' }}>{{ ucfirst($l) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-1">Description *</label>
        <textarea name="description" rows="4" required
                  class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500 resize-y">{{ $old('description') }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Language *</label>
            <input type="text" name="language" value="{{ $old('language', 'English') }}" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Price ($) *</label>
            <input type="number" name="price" value="{{ $old('price', '0') }}" min="0" step="0.01" required
                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-blue-500">
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" name="is_free" id="is_free" value="1" {{ $old('is_free') ? 'checked' : '' }}
               class="w-4 h-4 accent-blue-500">
        <label for="is_free" class="text-sm text-slate-300">This course is free</label>
    </div>
</div>

<div class="bg-slate-800 border border-slate-700 rounded-xl p-5 space-y-4">
    <h3 class="font-semibold text-slate-300 text-sm uppercase tracking-wide">Details</h3>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-1">What Students Will Learn</label>
        <textarea name="what_you_learn" rows="3"
                  placeholder="Enter comma-separated items, e.g. Build REST APIs, Deploy with Docker, ..."
                  class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 resize-y">{{ $old('what_you_learn') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-1">Requirements</label>
        <textarea name="requirements" rows="2"
                  placeholder="e.g. Basic PHP knowledge, A computer with internet access"
                  class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 resize-y">{{ $old('requirements') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-1">Thumbnail Image</label>
        @if($course?->thumbnail)
        <img src="{{ asset('storage/'.$course->thumbnail) }}" class="w-32 h-20 object-cover rounded-lg mb-2">
        @endif
        <input type="file" name="thumbnail" accept="image/*"
               class="block w-full text-sm text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
    </div>
</div>
