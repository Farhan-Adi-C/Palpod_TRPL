<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CommentController extends Controller
{
    /**
     * Display the comment moderation queue filtered by status.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Comment::class);

        $statusParam = (string) $request->query('status', CommentStatus::Pending->value);
        $statusFilter = $statusParam === 'all' ? null : CommentStatus::tryFrom($statusParam);
        $search = trim((string) $request->query('q', ''));

        $comments = Comment::query()
            ->with(['commentable', 'moderator:id,name'])
            ->when($statusFilter !== null, fn ($query) => $query->where('status', $statusFilter))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('author_name', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending' => Comment::query()->pending()->count(),
            'approved' => Comment::query()->approved()->count(),
            'rejected' => Comment::query()->rejected()->count(),
        ];

        return view('admin.comments.index', [
            'comments' => $comments,
            'counts' => $counts,
            'activeStatus' => $statusParam === 'all' ? 'all' : ($statusFilter?->value ?? CommentStatus::Pending->value),
            'search' => $search,
        ]);
    }

    /**
     * Approve a guest comment so it appears publicly.
     */
    public function approve(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('moderate', $comment);

        $comment->update([
            'status' => CommentStatus::Approved,
            'moderated_by' => $request->user()?->id,
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Komentar disetujui dan kini tampil di website.');
    }

    /**
     * Reject a guest comment.
     */
    public function reject(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('moderate', $comment);

        $comment->update([
            'status' => CommentStatus::Rejected,
            'moderated_by' => $request->user()?->id,
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Komentar berhasil ditolak.');
    }

    /**
     * Permanently delete a comment.
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
