<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Google\Client as GoogleClient;
use Google\Service\YouTube;
use Exception;

class CampaignController extends Controller
{

    public function index()
    {
        $campaigns = Auth::user()->campaigns()->latest()->get();

        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $user = Auth::user();

        if (!$user->google_token) {
            return redirect()->route('youtube.videos')
                ->with('error', 'You must connect your YouTube account first.');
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

            if ($client->isAccessTokenExpired() && $user->google_refresh_token) {
                $client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
                $newToken = $client->getAccessToken();
                $user->google_token = $newToken['access_token'];
                $user->save();
            }

            $youtube = new YouTube($client);
            $channels = $youtube->channels->listChannels('contentDetails', ['mine' => true]);

            if (count($channels->getItems()) === 0) {
                return redirect()->route('youtube.videos')
                    ->with('error', 'No YouTube channel found.');
            }

            $uploadsPlaylist = $channels[0]['contentDetails']['relatedPlaylists']['uploads'];

            $videos = $youtube->playlistItems->listPlaylistItems('snippet', [
                'playlistId' => $uploadsPlaylist,
                'maxResults' => 20,
            ]);

            return view('campaigns.create', [
                'videos' => $videos->getItems(),
            ]);
        } catch (Exception $e) {
            return redirect()->route('youtube.videos')
                ->with('error', 'Error fetching videos: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'youtube_video_id' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Campaign::create([
            'creator_id' => Auth::id(),
            'youtube_video_id' => $request->youtube_video_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'active',
        ]);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function refreshEngagement(Campaign $campaign)
    {
        $user = Auth::user();

        if (!$user->google_token) {
            return redirect()->route('campaigns.index')->with('error', 'YouTube account not connected.');
        }

        try {
            $client = new \Google\Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect'));
            $client->setAccessToken([
                'access_token' => $user->google_token,
                'refresh_token' => $user->google_refresh_token,
            ]);

            if ($client->isAccessTokenExpired() && $user->google_refresh_token) {
                $client->fetchAccessTokenWithRefreshToken($user->google_refresh_token);
                $newToken = $client->getAccessToken();
                $user->google_token = $newToken['access_token'];
                $user->save();
            }

            $youtube = new YouTube($client);

            $response = $youtube->videos->listVideos('statistics', [
                'id' => $campaign->youtube_video_id,
            ]);

            if (count($response->getItems()) > 0) {
                $stats = $response->getItems()[0]->getStatistics();

                $campaign->update([
                    'views' => $stats->getViewCount(),
                    'likes' => $stats->getLikeCount(),
                    'comments' => $stats->getCommentCount(),
                ]);
            }

            return redirect()->route('campaigns.index')->with('success', 'Engagement data refreshed!');
        } catch (\Exception $e) {
            return redirect()->route('campaigns.index')->with('error', 'Failed to fetch engagement: ' . $e->getMessage());
        }
    }
}
