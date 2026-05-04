<?php

namespace App\Http\Requests\Forum;

use App\Models\ForumThread;
use Illuminate\Foundation\Http\FormRequest;

class UpdateForumThreadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'category' => ['required', 'string', 'in:' . implode(',', ForumThread::CATEGORIES)],
        ];
    }
}
