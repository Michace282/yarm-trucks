<?php
namespace App\Http\Controllers;

use App\Models\ChatMessageMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'mms_media_file' => 'required|file|max:5120|mimes:jpg,jpeg,png,gif,pdf',
        ]);

        $file = $request->file('mms_media_file');

        $path = $file->store('chat', 'public');

        $media = ChatMessageMedia::create([
            'chat_message_id' => 0,
            'path' => $path,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return response()->json([
            'success' => true,
            'file_id' => $media->id,
            'url'     => Storage::disk('public')->url($path),
            'name'    => $file->getClientOriginalName(),
            'mime'    => $media->mime,
            'size'    => $media->size,
        ]);
    }
}