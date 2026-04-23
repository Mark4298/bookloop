<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = Conversation::with(['book', 'sender', 'receiver', 'messages.sender'])
            ->where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderByDesc('updated_at')
            ->get();

        $payload = $conversations->map(function (Conversation $conversation) use ($user) {
            $otherUser = $conversation->sender_id === $user->id ? $conversation->receiver : $conversation->sender;
            $lastMessage = $conversation->messages->first();

            return [
                'id' => $conversation->id,
                'book' => [
                    'id' => $conversation->book->id,
                    'title' => $conversation->book->title,
                    'price' => $conversation->book->price,
                    'photo' => $conversation->book->photo,
                ],
                'other_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'email' => $otherUser->email,
                    'profile_pic' => $otherUser->profile_pic,
                ],
                'messages' => $conversation->messages->map(function (Message $message) {
                    return [
                        'id' => $message->id,
                        'sender_id' => $message->sender_id,
                        'sender_name' => $message->sender->name ?? null,
                        'text' => $message->text,
                        'image' => $message->image,
                        'created_at' => $message->created_at->toDateTimeString(),
                    ];
                })->values(),
                'last_message' => $lastMessage ? [
                    'text' => $lastMessage->text,
                    'sender_id' => $lastMessage->sender_id,
                    'sender_name' => $lastMessage->sender->name ?? null,
                    'created_at' => $lastMessage->created_at->toDateTimeString(),
                ] : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'conversations' => $payload,
        ]);
    }

    public function getByBook(Request $request, $bookId)
    {
        $user = $request->user();
        $book = Book::with('user')->findOrFail($bookId);

        $senderId = min($user->id, $book->user_id);
        $receiverId = max($user->id, $book->user_id);

        $conversation = Conversation::where('book_id', $book->id)
            ->where(function ($query) use ($senderId, $receiverId) {
                $query->where('sender_id', $senderId)
                      ->where('receiver_id', $receiverId);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'book_id' => $book->id,
                'sender_id' => $senderId,
                'receiver_id' => $receiverId,
            ]);
        }

        $conversation->load(['book.user', 'messages.sender']);

        return response()->json([
            'status' => 'success',
            'conversation' => [
                'id' => $conversation->id,
                'book' => [
                    'id' => $conversation->book->id,
                    'title' => $conversation->book->title,
                    'price' => $conversation->book->price,
                    'photo' => $conversation->book->photo,
                    'user_id' => $conversation->book->user_id,
                ],
                'other_user' => [
                    'id' => $book->user->id,
                    'name' => $book->user->name,
                    'email' => $book->user->email,
                    'profile_pic' => $book->user->profile_pic,
                ],
                'messages' => $conversation->messages->reverse()->map(function (Message $message) {
                    return [
                        'id' => $message->id,
                        'sender_id' => $message->sender_id,
                        'sender_name' => $message->sender->name ?? null,
                        'text' => $message->text,
                        'image' => $message->image,
                        'created_at' => $message->created_at->toDateTimeString(),
                    ];
                })->values(),
            ],
        ]);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $conversation = Conversation::with(['book.user', 'messages.sender'])->findOrFail($id);

        if ($conversation->sender_id !== $user->id && $conversation->receiver_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $otherUser = $conversation->sender_id === $user->id ? $conversation->receiver : $conversation->sender;

        return response()->json([
            'status' => 'success',
            'conversation' => [
                'id' => $conversation->id,
                'book' => [
                    'id' => $conversation->book->id,
                    'title' => $conversation->book->title,
                    'price' => $conversation->book->price,
                    'photo' => $conversation->book->photo,
                    'user_id' => $conversation->book->user_id,
                ],
                'other_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'email' => $otherUser->email,
                    'profile_pic' => $otherUser->profile_pic,
                ],
                'messages' => $conversation->messages->reverse()->map(function (Message $message) {
                    return [
                        'id' => $message->id,
                        'sender_id' => $message->sender_id,
                        'sender_name' => $message->sender->name ?? null,
                        'text' => $message->text,
                        'image' => $message->image,
                        'created_at' => $message->created_at->toDateTimeString(),
                    ];
                })->values(),
            ],
        ]);
    }

    public function sendMessage(Request $request, $id)
    {
        $user = $request->user();
        $conversation = Conversation::with('book')->findOrFail($id);

        if ($conversation->sender_id !== $user->id && $conversation->receiver_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'text' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        if (empty($validated['text']) && empty($validated['image'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please send text or an image',
            ], 422);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'text' => $validated['text'] ?? '',
            'image' => $validated['image'] ?? null,
        ]);

        $message->load('sender');

        return response()->json([
            'status' => 'success',
            'message' => 'Message sent successfully',
            'message_item' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'text' => $message->text,
                'image' => $message->image,
                'created_at' => $message->created_at->toDateTimeString(),
            ],
        ]);
    }
}
