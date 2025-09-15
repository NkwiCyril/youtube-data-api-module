<?php

namespace App\Http\Controllers;

use App\Models\Engagement;
use App\Models\Wallet;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Google\Client as GoogleClient;
use Google\Service\YouTube;

class EngagementController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $request->validate([
            'type' => 'required|in:view,like,comment',
            'comment_text' => 'nullable|string|max:500'
        ]);

        $user = Auth::user();

        // Prevent duplicate engagement
        $alreadyEngaged = Engagement::where('user_id', $user->id)
            ->where('campaign_id', $campaign->id)
            ->where('type', $request->type)
            ->exists();

        if ($alreadyEngaged) {
            return response()->json(['message' => 'Already engaged'], 200);
        }

        // Authenticate with YouTube API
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

        try {
            if ($request->type === 'like') {
                // Add a like to the video
                $youtube->videos->rate($campaign->youtube_video_id, 'like');
            }

            if ($request->type === 'comment') {
                if (!$request->comment_text) {
                    return response()->json(['message' => 'Comment text is required'], 422);
                }

                // Post comment on YouTube
                $commentSnippet = new YouTube\CommentSnippet();
                $commentSnippet->setTextOriginal($request->comment_text);

                $topLevelComment = new YouTube\Comment();
                $topLevelComment->setSnippet($commentSnippet);

                $commentThreadSnippet = new YouTube\CommentThreadSnippet();
                $commentThreadSnippet->setVideoId($campaign->youtube_video_id);
                $commentThreadSnippet->setTopLevelComment($topLevelComment);

                $commentThread = new YouTube\CommentThread();
                $commentThread->setSnippet($commentThreadSnippet);

                $youtube->commentThreads->insert('snippet', $commentThread);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'YouTube API error: ' . $e->getMessage()], 500);
        }

        // Save engagement locally
        Engagement::create([
            'user_id' => $user->id,
            'campaign_id' => $campaign->id,
            'type' => $request->type,
        ]);

        // Reward system
        $rewardPoints = match($request->type) {
            'view' => 5,
            'like' => 10,
            'comment' => 15,
        };

        $wallet = $user->wallet;
        $wallet->adonpoints_balance += $rewardPoints;
        $wallet->save();

        return response()->json([
            'message' => "Engagement recorded & synced with YouTube! You earned {$rewardPoints} points."
        ], 201);
    }
}
