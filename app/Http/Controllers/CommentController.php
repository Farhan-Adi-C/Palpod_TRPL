<?php

namespace App\Http\Controllers;

use App\Enums\CommentStatus;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    /**
     * Store a new guest comment in the pending moderation queue.
     */
    public function store(StoreCommentRequest $request): RedirectResponse
    {
        $target = $request->resolveTarget();

        if ($target === null) {
            abort(404);
        }

        $validated = $request->validated();

        Comment::query()->create([
            'commentable_type' => $target::class,
            'commentable_id' => $target->id,
            'author_name' => $validated['author_name'],
            'body' => $validated['body'],
            'status' => CommentStatus::Pending,
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')),
        ]);

        return back()->with('comment_submitted', 'Terima kasih! Komentar Anda telah diterima dan menunggu persetujuan admin.');
    }
}
