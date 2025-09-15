<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="font-semibold text-xl text-gray-100">Create Campaign</h2> --}}
    </x-slot>

    <div class="py-6 max-w-xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('campaigns.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="youtube_video_id" class="block font-medium text-gray-700">Select a YouTube Video</label>
                    <select name="youtube_video_id" id="youtube_video_id" class="w-full border rounded p-2">
                        @foreach($videos as $video)
                            <option value="{{ $video->getSnippet()->getResourceId()->getVideoId() }}">
                                {{ $video->getSnippet()->getTitle() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="title" class="block font-medium text-gray-700">Campaign Title</label>
                    <input type="text" name="title" id="title" class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label for="description" class="block font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" class="w-full border rounded p-2"></textarea>
                </div>

                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                    Create Campaign
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
