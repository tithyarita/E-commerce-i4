<?php

namespace App\Http\Controllers;

use App\Models\Audience;
use App\Models\Article;
use Illuminate\Http\Request;

class AudienceController extends Controller
{
    public function subscribe()
    {
        $subscriptions = [
            'Samnang' => [
                'Computers in the next generation',
                'Chemistry in nature form',
                'The origin of water'
            ],
            'Veasna' => [
                'Climate changes in the last 3 years',
                'The origin of water',
                'Quantum computers, is it coming?'
            ],
            'Ratana' => [
                'Climate changes in the last 3 years',
                'Global warming is in its critical stage'
            ],
        ];

        foreach ($subscriptions as $audienceName => $articleNames) {
            $audience = Audience::where('name', $audienceName)->first();

            foreach ($articleNames as $title) {
                $article = Article::where('name', $title)->first();

                // subscribe (based on your diagram: audience belongs to one article)
                $audience->article_id = $article->id;
                $audience->save();
            }
        }

        return response()->json(['message' => 'Subscribed successfully']);
    }
}
