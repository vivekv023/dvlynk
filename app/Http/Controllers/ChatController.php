<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Card;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function startConversation(Request $request): JsonResponse
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
            'visitor_name' => 'required|string|max:255',
            'visitor_email' => 'nullable|email|max:255',
            'initial_message' => 'required|string|max:2000',
        ]);

        $card = Card::findOrFail($request->input('card_id'));
        
        $visitorId = $request->session()->get('chat_visitor_id', Str::uuid()->toString());
        $request->session()->put('chat_visitor_id', $visitorId);

        $conversation = Conversation::firstOrCreate(
            [
                'card_id' => $card->id,
                'visitor_id' => $visitorId,
            ],
            [
                'visitor_name' => $request->input('visitor_name'),
                'visitor_email' => $request->input('visitor_email'),
            ]
        );

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'visitor',
            'sender_id' => null,
            'content' => $request->input('initial_message'),
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        if ($card->user) {
            $card->user->notify(new NewMessageNotification($conversation, $message));
        }

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'message' => $message,
        ]);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'content' => 'required|string|max:2000',
        ]);

        $conversation = Conversation::findOrFail($request->input('conversation_id'));
        
        $senderType = 'visitor';
        $senderId = null;
        
        if (Auth::check()) {
            $senderType = 'owner';
            $senderId = Auth::id();
        } else {
            $visitorId = $request->session()->get('chat_visitor_id');
            if ($visitorId && $conversation->visitor_id !== $visitorId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => $senderType,
            'sender_id' => $senderId,
            'content' => $request->input('content'),
        ]);

        $conversation->update([
            'last_message_at' => now(),
            'is_read_by_owner' => $senderType === 'owner',
            'is_read_by_visitor' => $senderType === 'visitor',
        ]);

        if ($senderType === 'owner') {
            $conversation->update(['is_read_by_visitor' => false]);
        }

        return response()->json([
            'success' => true,
            'message' => $message->load('sender'),
        ]);
    }

    public function getMessages(Request $request, int $conversationId): JsonResponse
    {
        $conversation = Conversation::findOrFail($conversationId);
        
        $visitorId = $request->session()->get('chat_visitor_id');
        
        if (!Auth::check() && $conversation->visitor_id !== $visitorId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if (Auth::check() && Auth::user()->id === $conversation->card->user_id) {
            $conversation->markAsReadByOwner();
        }

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'messages' => $messages->items(),
            'has_more' => $messages->hasMorePages(),
        ]);
    }

    public function getConversations(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $conversations = Conversation::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['card', 'latestMessage'])
        ->orderBy('last_message_at', 'desc')
        ->paginate(20);

        return response()->json([
            'success' => true,
            'conversations' => $conversations->items(),
            'total' => $conversations->total(),
            'current_page' => $conversations->currentPage(),
        ]);
    }

    public function getUnreadCount(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $count = Conversation::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('is_read_by_owner', false)
        ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }

    public function markAsRead(Request $request, int $conversationId): JsonResponse
    {
        $conversation = Conversation::findOrFail($conversationId);
        $user = $request->user();
        
        if ($conversation->card->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $conversation->markAsReadByOwner();

        return response()->json([
            'success' => true,
            'message' => 'Marked as read',
        ]);
    }

    public function deleteConversation(Request $request, int $conversationId): JsonResponse
    {
        $conversation = Conversation::findOrFail($conversationId);
        $user = $request->user();
        
        if ($conversation->card->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted',
        ]);
    }

    public function checkConversation(Request $request): JsonResponse
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
        ]);

        $visitorId = $request->session()->get('chat_visitor_id');
        
        if (!$visitorId) {
            return response()->json([
                'success' => true,
                'has_conversation' => false,
            ]);
        }

        $conversation = Conversation::where('card_id', $request->input('card_id'))
            ->where('visitor_id', $visitorId)
            ->first();

        return response()->json([
            'success' => true,
            'has_conversation' => !!$conversation,
            'conversation_id' => $conversation?->id,
            'visitor_name' => $conversation?->visitor_name,
        ]);
    }
}
