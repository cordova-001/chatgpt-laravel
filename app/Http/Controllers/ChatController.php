<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $client = OpenAI::client(env('OPENAI_API_KEY'));

        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini', // or "gpt-3.5-turbo" if you want cheaper
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                ['role' => 'user', 'content' => $request->input('message')],
            ],
        ]);

        
        $rawReply = $response->choices[0]->message->content;

        // Convert Markdown to HTML
        $converter = new CommonMarkConverter();
        $htmlReply = $converter->convert($rawReply)->getContent();

        return response()->json([
            // 'reply' => $response->choices[0]->message->content,
            'reply' => $htmlReply, 
        ]);
    }
}
