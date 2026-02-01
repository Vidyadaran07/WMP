@extends('layouts.user')

@section('title', 'Conversation with ' . $user->name . ' - WMP Creative Agency')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('user.messages.index') }}" 
                   class="mr-4 text-blue-100 hover:text-white">
                    ← Back
                </a>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <span class="text-blue-600 font-semibold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    <p class="text-blue-100 text-sm">{{ $user->email }}</p>
                </div>
            </div>
            @if($projects->count() > 0)
            <div class="flex items-center gap-4">
                <select id="projectFilter" onchange="filterByProject(this.value)" 
                        class="px-4 py-2 bg-white bg-opacity-20 text-white rounded-lg border border-white border-opacity-30">
                    <option value="">All Messages</option>
                    @foreach($projects as $proj)
                    <option value="{{ $proj->id }}" {{ $project && $project->id == $proj->id ? 'selected' : '' }}>
                        {{ $proj->title }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Messages Container -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6" style="height: 500px; overflow-y: auto;" id="messagesContainer">
        @if($messages->count() > 0)
        <div class="space-y-4">
            @foreach($messages as $msg)
            <div class="flex {{ $msg->sender_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-md {{ $msg->sender_id === Auth::id() ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-900' }} rounded-lg p-4">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center">
                            <span class="font-semibold">{{ $msg->sender->name }}</span>
                            @if($msg->project)
                            <span class="ml-2 text-xs opacity-75">({{ $msg->project->title }})</span>
                            @endif
                        </div>
                        <span class="text-xs opacity-75 ml-4">
                            {{ $msg->created_at->format('h:i A') }}
                        </span>
                    </div>
                    <p class="whitespace-pre-wrap">{{ $msg->message }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <p>No messages yet. Start the conversation!</p>
        </div>
        @endif
    </div>

    <!-- Message Form -->
    <form method="POST" action="{{ route('user.messages.store', $user) }}" 
          id="messageForm" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        
        @if($projects->count() > 0)
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Related Project (Optional)</label>
            <select name="project_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">No project</option>
                @foreach($projects as $proj)
                <option value="{{ $proj->id }}" {{ $project && $project->id == $proj->id ? 'selected' : '' }}>
                    {{ $proj->title }}
                </option>
                @endforeach
            </select>
        </div>
        @endif

        <div class="flex gap-4">
            <textarea name="message" 
                      rows="3" 
                      required
                      placeholder="Type your message..."
                      class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('message') border-red-500 @enderror"></textarea>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition self-end">
                Send
            </button>
        </div>
        @error('message')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </form>
</div>

<script>
function filterByProject(projectId) {
    const url = projectId 
        ? '{{ route("user.messages.show", $user) }}/project/' + projectId
        : '{{ route("user.messages.show", $user) }}';
    window.location.href = url;
}

// Auto-scroll to bottom on load
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('messagesContainer');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
});
</script>
@endsection

