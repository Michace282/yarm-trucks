<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
	protected $fillable = [
		'chat_id',
		'from_user_id',
		'to_user_id',
		'message',
		'is_read',
		'read_at',
	];

	protected $casts = [
		'is_read' => 'boolean',
		'read_at' => 'datetime',
	];

	public function chat(): BelongsTo
	{
		return $this->belongsTo(Chat::class);
	}

	public function fromUser(): BelongsTo
	{
		return $this->belongsTo(User::class, 'from_user_id');
	}

	public function toUser(): BelongsTo
	{
		return $this->belongsTo(User::class, 'to_user_id');
	}

	public function media()
	{
		return $this->hasMany(ChatMessageMedia::class);
	}
}
