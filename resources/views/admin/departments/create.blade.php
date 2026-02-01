@extends('layouts.admin')

@section('title', 'Create Department - Admin Panel')
@section('page-title', 'Create Department')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 lg:space-y-10">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">New Department</h1>
                <p class="mt-1 text-sm text-gray-500">Capture high-level details. Data is stored temporarily until the HR integration is complete.</p>
            </div>
            <a href="{{ route('admin.departments.index') }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Departments
            </a>
        </div>
        <form action="{{ route('admin.departments.store') }}" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Department Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. Creative Design">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="lead" class="block text-sm font-medium text-gray-700">Department Lead <span class="text-red-500">*</span></label>
                    <input type="text" id="lead" name="lead" value="{{ old('lead') }}" required class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. Anita Sharma">
                    @error('lead')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="headcount" class="block text-sm font-medium text-gray-700">Headcount</label>
                    <input type="number" id="headcount" name="headcount" min="0" value="{{ old('headcount') }}" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. 12">
                    @error('headcount')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                        <option value="on_hold" @selected(old('status') === 'on_hold')>On Hold</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Summarize responsibilities, scope, or goals">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="rounded-lg bg-blue-50 border border-blue-100 p-4 text-sm text-blue-700">
                <strong>Heads-up:</strong> This form stores a draft only. Wire it to the real database once the Department model is available.
            </div>
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.departments.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</a>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Draft
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

