<?php

namespace App\Domains\DataManagement\Search\Services;

use Illuminate\Support\Facades\DB;

class SearchService
{
    public function search(string $query, ?string $domain = null): array
    {
        $results = [];
        $q = "%{$query}%";

        if (!$domain || $domain === 'bulletin') {
            $posts = DB::table('bulletin_posts')
                ->where('title', 'LIKE', $q)
                ->orWhere('body', 'LIKE', $q)
                ->get(['id', 'title', 'body']);
            foreach ($posts as $post) {
                $results[] = [
                    'domain' => 'bulletin',
                    'type' => '掲示板投稿',
                    'id' => $post->id,
                    'title' => $post->title,
                    'excerpt' => mb_strimwidth($post->body, 0, 100, '...'),
                    'url' => route('bulletin.posts.show', $post->id),
                ];
            }
        }

        if (!$domain || $domain === 'tasks') {
            $tasks = DB::table('tasks')
                ->where('title', 'LIKE', $q)
                ->orWhere('description', 'LIKE', $q)
                ->get(['id', 'title', 'description']);
            foreach ($tasks as $task) {
                $results[] = [
                    'domain' => 'tasks',
                    'type' => 'タスク',
                    'id' => $task->id,
                    'title' => $task->title,
                    'excerpt' => mb_strimwidth($task->description ?? '', 0, 100, '...'),
                    'url' => route('tasks.show', $task->id),
                ];
            }
        }

        if (!$domain || $domain === 'daily_reports') {
            $reports = DB::table('daily_reports')
                ->where('work_done', 'LIKE', $q)
                ->orWhere('issues', 'LIKE', $q)
                ->get(['id', 'report_date', 'work_done']);
            foreach ($reports as $report) {
                $results[] = [
                    'domain' => 'daily_reports',
                    'type' => '日報',
                    'id' => $report->id,
                    'title' => '日報: ' . $report->report_date,
                    'excerpt' => mb_strimwidth($report->work_done, 0, 100, '...'),
                    'url' => route('daily-reports.show', $report->id),
                ];
            }
        }

        if (!$domain || $domain === 'contacts') {
            $contacts = DB::table('contacts')
                ->where('last_name', 'LIKE', $q)
                ->orWhere('first_name', 'LIKE', $q)
                ->orWhere('email', 'LIKE', $q)
                ->orWhere('company', 'LIKE', $q)
                ->get(['id', 'last_name', 'first_name', 'email', 'company']);
            foreach ($contacts as $contact) {
                $results[] = [
                    'domain' => 'contacts',
                    'type' => '連絡先',
                    'id' => $contact->id,
                    'title' => "{$contact->last_name} {$contact->first_name}",
                    'excerpt' => "{$contact->company} {$contact->email}",
                    'url' => route('contacts.show', $contact->id),
                ];
            }
        }

        return $results;
    }
}
