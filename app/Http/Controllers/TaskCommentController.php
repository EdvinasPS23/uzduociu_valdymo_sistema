<?php

namespace App\Http\Controllers;

use App\Models\TaskComment;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    /**
     * Komentaro trynimas
     * (kol kas – be teisių tikrinimo)
     */
    public function destroy(TaskComment $comment)
    {
        $comment->delete();

        return back();
    }
}
