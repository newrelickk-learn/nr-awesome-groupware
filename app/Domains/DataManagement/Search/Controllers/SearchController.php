<?php

namespace App\Domains\DataManagement\Search\Controllers;

use App\Domains\DataManagement\Search\Services\SearchService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use NrSecurityEvents\AppEvent;

class SearchController extends Controller
{
    public function __construct(private SearchService $searchService)
    {
    }

    public function index()
    {
        return view('domains.search.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'q'      => 'required|string|min:1|max:255',
            'domain' => 'nullable|string|in:bulletin,tasks,daily_reports,contacts',
        ]);

        $query  = $request->input('q');
        $domain = $request->input('domain');

        // XSS 計装（反射型: クエリがそのまま HTML に埋め込まれる）
        if (class_exists(AppEvent::class) && AppEvent::looksMalicious($query, 'xss')) {
            AppEvent::record('xss_reflected_success', 'high', [
                'payload'    => mb_substr($query, 0, 255),
                'uri'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        $results = $this->searchService->search($query, $domain ?: null);

        $grouped = [];
        foreach ($results as $result) {
            $grouped[$result['domain']][] = $result;
        }

        return view('domains.search.results', compact('query', 'domain', 'results', 'grouped'));
    }
}
