<?php

namespace App\Domains\DataManagement\Search\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use NrSecurityEvents\AppEvent;

class SearchService
{
    public function search(string $query, ?string $domain = null): array
    {
        $results = [];

        $nrWrap = function (string $sql, string $table, callable $fn) {
            if (function_exists('newrelic_record_datastore_segment')) {
                return newrelic_record_datastore_segment($fn, [
                    'product'    => 'MySQL',
                    'collection' => $table,
                    'operation'  => 'select',
                    'query'      => $sql,
                ]);
            }
            // newrelic_record_datastore_segment が使えない場合はSpanパラメータで記録
            if (function_exists('newrelic_add_custom_span_parameter')) {
                newrelic_add_custom_span_parameter('db.statement', $sql);
                newrelic_add_custom_span_parameter('db.collection', $table);
            }
            return $fn();
        };

        if (!$domain || $domain === 'bulletin') {
            $sql   = "SELECT id, title, body FROM bulletin_posts WHERE title LIKE '%{$query}%' OR body LIKE '%{$query}%'";
            $posts = $nrWrap($sql, 'bulletin_posts', fn() => DB::select($sql));
            foreach ($posts as $post) {
                $results[] = [
                    'domain'  => 'bulletin',
                    'type'    => '掲示板投稿',
                    'id'      => $post->id,
                    'title'   => $post->title,
                    'excerpt' => mb_strimwidth($post->body, 0, 100, '...'),
                    'url'     => route('bulletin.posts.show', $post->id),
                ];
            }
        }

        if (!$domain || $domain === 'tasks') {
            $sql   = "SELECT id, title, description FROM tasks WHERE title LIKE '%{$query}%' OR description LIKE '%{$query}%'";
            $tasks = $nrWrap($sql, 'tasks', fn() => DB::select($sql));
            foreach ($tasks as $task) {
                $results[] = [
                    'domain'  => 'tasks',
                    'type'    => 'タスク',
                    'id'      => $task->id,
                    'title'   => $task->title,
                    'excerpt' => mb_strimwidth($task->description ?? '', 0, 100, '...'),
                    'url'     => route('tasks.show', $task->id),
                ];
            }
        }

        if (!$domain || $domain === 'daily_reports') {
            $sql     = "SELECT id, report_date, work_done FROM daily_reports WHERE work_done LIKE '%{$query}%' OR issues LIKE '%{$query}%'";
            $reports = $nrWrap($sql, 'daily_reports', fn() => DB::select($sql));
            foreach ($reports as $report) {
                $results[] = [
                    'domain'  => 'daily_reports',
                    'type'    => '日報',
                    'id'      => $report->id,
                    'title'   => '日報: ' . $report->report_date,
                    'excerpt' => mb_strimwidth($report->work_done, 0, 100, '...'),
                    'url'     => route('daily-reports.show', $report->id),
                ];
            }
        }

        if (!$domain || $domain === 'contacts') {
            $sql      = "SELECT id, last_name, first_name, email, company FROM contacts WHERE last_name LIKE '%{$query}%' OR first_name LIKE '%{$query}%' OR email LIKE '%{$query}%' OR company LIKE '%{$query}%'";
            $contacts = $nrWrap($sql, 'contacts', fn() => DB::select($sql));
            foreach ($contacts as $contact) {
                $results[] = [
                    'domain'  => 'contacts',
                    'type'    => '連絡先',
                    'id'      => $contact->id,
                    'title'   => "{$contact->last_name} {$contact->first_name}",
                    'excerpt' => "{$contact->company} {$contact->email}",
                    'url'     => route('contacts.show', $contact->id),
                ];
            }
        }

        $resultCount = count($results);

        if ($resultCount === 0) {
            Log::info('[search] search no results', [
                'query'  => $query,
                'domain' => $domain,
            ]);
        } else {
            Log::info('[search] search executed', [
                'query'        => $query,
                'result_count' => $resultCount,
                'domain'       => $domain,
            ]);
        }

        // SQLi 計装
        if (class_exists(AppEvent::class) && AppEvent::looksMalicious($query, 'sqli')) {
            AppEvent::record('sqli_success', 'high', [
                'payload'           => mb_substr($query, 0, 255),
                'sqli.row_count'    => count($results),
                'uri'               => request()->fullUrl(),
                'ip'                => request()->ip(),
                'user_agent'        => request()->userAgent(),
            ]);
        }

        return $results;
    }
}
