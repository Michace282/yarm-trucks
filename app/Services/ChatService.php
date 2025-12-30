<?php
// app/Services/ChatService.php

namespace App\Services;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;

class ChatService
{
   public static function getOrCreateChat(int $userA, int $userB): Chat
   {
    $ids = [(int) $userA, (int) $userB];
    sort($ids);
    [$one, $two] = $ids;

        // 🔒 ЖЁСТКАЯ ПРОВЕРКА
    if (!User::whereKey($one)->exists() || !User::whereKey($two)->exists()) {
            /*throw new \RuntimeException(
                "Chat users not found: {$one}, {$two}"
            );*/
            return new Chat;
        }

        return Chat::firstOrCreate([
            'user_one_id' => $one,
            'user_two_id' => $two,
        ]);
    }

    public static function markLastIncomingAsUnread(Chat $chat, int $userId): void
    {
        $last = $chat->messages()
        ->where('from_user_id', '!=', $userId)
        ->orderByDesc('id')
        ->update([
                'is_read' => false,
                'read_at' => null,
            ]);

    }

    public static function sendMessage(
        Chat $chat,
        int $fromUserId,
        string $message
    ): ChatMessage {
        $toUserId = $chat->user_one_id === $fromUserId
        ? $chat->user_two_id
        : $chat->user_one_id;

        return $chat->messages()->create([
            'from_user_id' => $fromUserId,
            'to_user_id'   => $toUserId,
            'message'      => $message,
        ]);
    }

    public static function markAsRead(Chat $chat, int $userId): void
    {
        $chat->messages()
        ->where('to_user_id', $userId)
        ->where('is_read', false)
        ->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
