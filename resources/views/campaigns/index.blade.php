<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <a href="{{ route('campaigns.create') }}"
               class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                New Campaign
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($campaigns->isEmpty())
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No campaigns yet</h3>
                <p class="text-gray-500 mb-6">Create your first campaign to start engaging with your audience.</p>
                <a href="{{ route('campaigns.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Create Campaign
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($campaigns as $campaign)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <!-- Status Badge -->
                        <div class="p-4 pb-0">
                            @if($campaign->status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                    Active
                                </span>
                            @elseif($campaign->status === 'paused')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-1.5"></span>
                                    Paused
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-1.5"></span>
                                    {{ ucfirst($campaign->status) }}
                                </span>
                            @endif
                        </div>

                        <!-- Video -->
                        <div class="px-4 pb-4">
                            <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden">
                                <iframe width="100%" height="100%"
                                        src="https://www.youtube.com/embed/{{ $campaign->youtube_video_id }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        class="w-full h-full">
                                </iframe>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="px-4 pb-6">
                            <h3 class="font-semibold text-lg text-gray-900 mb-2">{{ $campaign->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $campaign->description }}</p>

                            <!-- Video Stats -->
                            <div class="flex justify-between text-center mb-6 bg-gray-50 rounded-lg p-4">
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <div class="text-lg font-semibold text-gray-900">{{ number_format($campaign->views) }}</div>
                                    <div class="text-xs text-gray-500">Views</div>
                                </div>
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    <div class="text-lg font-semibold text-gray-900">{{ number_format($campaign->likes) }}</div>
                                    <div class="text-xs text-gray-500">Likes</div>
                                </div>
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <div class="text-lg font-semibold text-gray-900">{{ number_format($campaign->comments) }}</div>
                                    <div class="text-xs text-gray-500">Comments</div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="space-y-3">
                                <!-- Engagement Buttons -->
                                
                                {{-- Like Button --}}
                                <form action="{{ route('campaigns.engage', $campaign) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="type" value="like">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 rounded-lg text-sm font-medium transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                        Like
                                    </button>
                                </form>

                                {{-- Comment Form --}}
                                <form action="{{ route('campaigns.engage', $campaign) }}" method="POST" class="mt-4 bg-gray-50 rounded-lg p-4">
                                    @csrf
                                    <input type="hidden" name="type" value="comment">
                                    <div class="space-y-3">
                                        <label class="block text-sm font-medium text-gray-700">Leave a comment</label>
                                        <textarea name="comment_text" 
                                                rows="3"
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                                                placeholder="Share your thoughts about this video..." 
                                                required></textarea>
                                        <div class="flex">
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg text-sm font-medium transition-colors">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                </svg>
                                                Post Comment
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Refresh Button -->
                                <form action="{{ route('campaigns.refresh', $campaign) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-medium rounded-lg transition-colors">
                                        Refresh Stats
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .aspect-video {
            aspect-ratio: 16 / 9;
        }
    </style>
</x-app-layout>