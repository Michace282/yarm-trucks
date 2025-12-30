<?php
// app/Models/ChatMessageMedia.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;


class ChatMessageMedia extends Model
{
    protected $fillable = ['chat_message_id', 'path', 'mime', 'size'];
    protected $appends = [
        'url',
        'is_image',
        'is_pdf',
    ];
/* ================= Relations ================= */

    public function message()
    {
        return $this->belongsTo(ChatMessage::class, 'chat_message_id');
    }

    /* ================= Accessors ================= */

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function getIsPdfAttribute(): bool
    {
        return $this->mime === 'application/pdf';
    }

    /* ================= Helpers ================= */

    public function filename(): string
    {
        return basename($this->path);
    }

    public function sizeKb(): string
    {
        return round($this->size / 1024, 1) . ' KB';
    }
}
