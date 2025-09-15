<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Google\Client as GoogleClient;
use Google\Service\YouTube;
use Exception;
use Illuminate\Support\Facades\Log;


class YouTubeController extends Controller
{
    /**
     * Step 1: Redirect to Google for OAuth
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes([
                'https://www.googleapis.com/auth/youtube.force-ssl',
                'https://www.googleapis.com/auth/youtube',
                'https://www.googleapis.com/auth/youtube.readonly'
            ])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    /**
     * Step 2: Handle callback from Google
     */
    public function callback()
    {
        try {
            // Get Google user
            $googleUser = Socialite::driver('google')->user();

            $user = Auth::user();

            // Save tokens for later API calls
            $user->youtube_channel_id = $googleUser->id;
            $user->google_token = $googleUser->token;
            $user->google_refresh_token = $googleUser->refreshToken;
            $user->save();

            return redirect()->route('youtube.videos')
                ->with('success', 'YouTube account connected successfully!');
        } catch (Exception $e) {
            return redirect()->route('youtube.videos')
                ->with('error', 'Failed to connect YouTube account: ' . $e->getMessage());
        }
    }

    /**
     * Step 3: Fetch YouTube videos for the logged-in user
     */
    public function videos()
    {
        $user = Auth::user();

        // If user has not connected YT yet
        if (!$user->google_token) {
            return view('youtube.videos', [
                'videos' => [],
                'error' => 'No YouTube account connected. Please connect to see your videos.',
            ]);
        }

        try {
            $client = new GoogleClient();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect'));
            $client->setAccessToken([
                'access_token' => $user->google_token,
                'refresh_token' => $user->google_refresh_token,
            ]);

            // Refresh token if expired
            if ($client->isAccessTokenExpired() && $user->google_refresh_token) {
                $client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
                $newToken = $client->getAccessToken();
                $user->google_token = $newToken['access_token'];
                $user->save();
            }

            $youtube = new YouTube($client);

            // Get channel uploads playlist
            $channels = $youtube->channels->listChannels('contentDetails', ['mine' => true]);
            
            
            logger()->info('Channels: ', [
                'channels' => $channels
            ]);

            if (count($channels->getItems()) === 0) {
                return view('youtube.videos', [
                    'videos' => [],
                    'error' => 'No YouTube channel found for this account.',
                ]);
            }

            $uploadsPlaylist = $channels[0]['contentDetails']['relatedPlaylists']['uploads'];

            // Get videos
            $videos = $youtube->playlistItems->listPlaylistItems('snippet', [
                'playlistId' => $uploadsPlaylist,
                'maxResults' => 10,
            ]);

            Log::info($videos->getItems());

            return view('youtube.videos', [
                'videos' => $videos->getItems(),
            ]);
        } catch (Exception $e) {
            return view('youtube.videos', [
                'videos' => [],
                'error' => 'Error fetching YouTube videos: ' . $e->getMessage(),
            ]);
        }
    }
}
