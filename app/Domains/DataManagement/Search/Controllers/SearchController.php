<?php

namespace App\Domains\DataManagement\Search\Controllers;

use App\Domains\DataManagement\Search\Services\SearchService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
            'q' => 'required|string|min:1|max:255',
            'domain' => 'nullable|string|in:bulletin,tasks,daily_reports,contacts',
        ]);

        $query = $request->input('q');
        $domain = $request->input('domain');

        $results = $this->searchService->search($query, $domain ?: null);

        // ドメイン別にグループ化
        $grouped = [];
        foreach ($results as $result) {
            $grouped[$result['domain']][] = $result;
        }

        return view('domains.search.results', compact('query', 'domain', 'results', 'grouped'));
    }
}
