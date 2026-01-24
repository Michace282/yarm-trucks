<?php
// app/Services/ChatService.php

namespace App\Services;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;

class ChatService
{
 public static function getOrCreateChat(int $user1, int $user2, int $cargoID, int $truckID)
 {
    [$userOne, $userTwo] = collect([$user1, $user2])->sort()->values();

        return Chat::firstOrCreate([
            'user_one_id' => $userOne,
            'user_two_id' => $userTwo,
            'cargo_id'    => $cargoID,
            'truck_id'    => $truckID,
        ]);
}

public static function getCargoChat(int $user1, int $user2, int $cargoID)
{
 [$userOne, $userTwo] = collect([$user1, $user2])->sort()->values();
    return Chat::where([
        'user_one_id' => $userOne,
        'user_two_id' => $userTwo,
        'cargo_id'    => $cargoID,
    ])->first();
}

public static function getTruckChat(int $user1, int $user2, int $truckID)
{
     [$userOne, $userTwo] = collect([$user1, $user2])->sort()->values();
    return Chat::where([
        'user_one_id' => $userOne,
        'user_two_id' => $userTwo,
        'truck_id'    => $truckID,
    ])->first();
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
