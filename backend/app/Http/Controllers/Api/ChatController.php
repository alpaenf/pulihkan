<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ChatController extends Controller
{
    /**
     * Get all conversations for the user.
     */
    public function index(Request $request)
    {
        $conversations = $request->user()
            ->aiConversations()
            ->with('latestMessage')
            ->orderBy('last_message_at', 'desc')
            ->get();

        return response()->json($conversations);
    }

    /**
     * Get a specific conversation with messages.
     */
    public function show(Request $request, $id)
    {
        $conversation = $request->user()
            ->aiConversations()
            ->with('messages')
            ->findOrFail($id);

        return response()->json($conversation);
    }

    /**
     * Send a message and get AI response.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:1|max:1000',
            'conversation_id' => 'nullable|exists:ai_conversations,id',
        ]);

        $user = $request->user();

        // Create or get conversation
        if ($request->conversation_id) {
            $conversation = $user->aiConversations()->findOrFail($request->conversation_id);
        } else {
            // Create new conversation
            $conversation = $user->aiConversations()->create([
                'title' => $this->generateTitle($request->message),
                'last_message_at' => now(),
            ]);
        }

        // Save user message
        $userMessage = $conversation->messages()->create([
            'role' => 'user',
            'content' => $request->message,
        ]);

        // Get conversation history (last 10 messages for context)
        $history = $conversation->messages()
            ->orderBy('id', 'desc')
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn($msg) => [
                'role' => $msg->role,
                'content' => $msg->content
            ])
            ->toArray();

        // Call AI service
        try {
            $response = Http::timeout(30)->post(env('AI_SERVICE_URL', 'http://127.0.0.1:8001') . '/chat', [
                'message' => $request->message,
                'conversation_history' => $history,
            ]);

            if ($response->successful()) {
                $aiData = $response->json();
                
                // Save AI response
                $aiMessage = $conversation->messages()->create([
                    'role' => 'ai',
                    'content' => $aiData['response'],
                    'metadata' => [
                        'emotion' => $aiData['emotion'] ?? null,
                        'sentiment' => $aiData['sentiment'] ?? null,
                    ],
                ]);

                // Update conversation timestamp
                $conversation->update(['last_message_at' => now()]);

                return response()->json([
                    'conversation_id' => $conversation->id,
                    'user_message' => $userMessage,
                    'ai_message' => $aiMessage,
                ]);
            } else {
                throw new \Exception('AI service returned error');
            }
        } catch (\Exception $e) {
            // Save error message
            $aiMessage = $conversation->messages()->create([
                'role' => 'ai',
                'content' => 'Maaf, aku sedang mengalami kendala teknis. Coba lagi sebentar lagi ya! 😊',
            ]);

            return response()->json([
                'conversation_id' => $conversation->id,
                'user_message' => $userMessage,
                'ai_message' => $aiMessage,
                'error' => 'AI service unavailable',
            ], 503);
        }
    }

    /**
     * Delete a conversation.
     */
    public function destroy(Request $request, $id)
    {
        $conversation = $request->user()
            ->aiConversations()
            ->findOrFail($id);

        $conversation->delete();

        return response()->json(['message' => 'Conversation deleted']);
    }

    /**
     * Generate conversation title from first message.
     */
    private function generateTitle(string $message): string
    {
        $title = substr($message, 0, 50);
        if (strlen($message) > 50) {
            $title .= '...';
        }
        return $title;
    }
}
