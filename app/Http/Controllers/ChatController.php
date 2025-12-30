<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ChatMessageMedia;
use App\Services\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
	public function messages(User $user, Request $request)
	{
		$chat = ChatService::getOrCreateChat(auth()->id(), $user->id);

		$query = $chat->messages()
		->with(['fromUser', 'media'])
		->orderBy('id');

		if ($request->filled('after_id')) {
			$query->where('id', '>', (int) $request->after_id);
		}

		return $query->get();
	}

	public static function markLastIncomingAsUnread(User $user, Request $request)
	{
		$chat = ChatService::getOrCreateChat(auth()->id(), $user->id);

		ChatService::markLastIncomingAsUnread($chat, auth()->id());

		return response()->json(['ok' => true]);
	}

	public function info(User $user, Request $request)
	{
		return $user;
	}

	public function send(Request $request, User $user)
	{
		$request->validate([
			'message'        => 'nullable|string',
			'documents_ids'  => 'nullable|string',
		]);

		$chat = ChatService::getOrCreateChat(auth()->id(), $user->id);

        // 1️⃣ создаём сообщение
		$message = ChatService::sendMessage(
			$chat,
			auth()->id(),
			$request->message ?? ''
		);

        // 2️⃣ привязываем файлы (КЛЮЧЕВО)
		if ($request->filled('documents_ids')) {

			$ids = collect(explode(';', $request->documents_ids))
			->filter()
			->map(fn ($id) => (int) $id)
			->all();

			ChatMessageMedia::whereIn('id', $ids)
			->update([
				'chat_message_id' => $message->id,
			]);
		}

		return response()->json(['ok' => true]);
	}

	public function markRead(User $user)
	{
		$chat = ChatService::getOrCreateChat(auth()->id(), $user->id);

		ChatService::markAsRead($chat, auth()->id());

		return response()->json(['ok' => true]);
	}
}
