<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('YouTube Videos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                    @endif

                    @if(isset($error))
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                        {{ $error }}
                    </div>
                    @endif

                    @if(empty($videos))
                    <div class="text-center py-8">
                        <p class="text-gray-500 mb-4">No videos found or no YouTube channel connected.</p>
                        <a href="{{ route('youtube.redirect') }}"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Connect YouTube Channel
                        </a>
                    </div>
                    @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($videos as $video)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            @if($video->getSnippet()->getThumbnails()->getHigh())
                            <img src="{{ $video->getSnippet()->getThumbnails()->getHigh()->getUrl() }}"
                                alt="{{ $video->getSnippet()->getTitle() }}" class="w-full h-48 object-cover">
                            @endif

                            <div class="p-4">
                                <h3 class="font-semibold text-lg mb-2 line-clamp-2">
                                    {{ $video->getSnippet()->getTitle() }}
                                </h3>

                                <p class="text-gray-600 text-sm mb-2 line-clamp-3">
                                    {{ $video->getSnippet()->getDescription() }}
                                </p>

                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <span>{{ \Carbon\Carbon::parse($video->getSnippet()->getPublishedAt())->format('M d,
                                        Y') }}</span>
                                    <a href="https://www.youtube.com/watch?v={{ $video->getSnippet()->getResourceId()->getVideoId() }}"
                                        target="_blank" class="text-red-600 hover:text-red-800 font-medium">
                                        Watch on YouTube
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>