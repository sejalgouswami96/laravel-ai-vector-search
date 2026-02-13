<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\EmbeddingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    private const TOP_K = 10;
    private const MIN_SIMILARITY = 0.0;

    public function index(Request $request, EmbeddingService $embedding): View
    {
        $query = $request->input('q', '');
        $results = collect();
        $scores = [];
        $usedVectorSearch = false;

        if ($query !== '') {
            $queryEmbedding = $embedding->embed($query);
            $withEmbedding = Category::whereNotNull('embedding')->get();
           
            if ($queryEmbedding !== null && $withEmbedding->isNotEmpty()) {
                print_r($withEmbedding);
           exit;
                $usedVectorSearch = true;
                $scored = $withEmbedding->map(function (Category $category) use ($queryEmbedding, $embedding) {
                    $catEmbedding = $category->embedding;
                    if (!is_array($catEmbedding)) {
                        return ['category' => $category, 'score' => 0.0];
                    }
                    $score = $embedding->cosineSimilarity($queryEmbedding, $catEmbedding);
                    return ['category' => $category, 'score' => $score];
                })
                    ->filter(fn ($item) => $item['score'] >= self::MIN_SIMILARITY)
                    ->sortByDesc('score')
                    ->take(self::TOP_K);

                $results = $scored->pluck('category')->values();
                $scores = $scored->mapWithKeys(fn ($item) => [$item['category']->id => $item['score']])->all();
            }

            if ($results->isEmpty() && !$usedVectorSearch) {
                $term = '%' . $query . '%';
                $results = Category::query()
                    ->where(function ($q) use ($term) {
                        $q->where('main_category', 'like', $term)
                            ->orWhere('sub_category', 'like', $term)
                            ->orWhere('service', 'like', $term)
                            ->orWhere('keywords', 'like', $term);
                    })
                    ->get();
            }
        }

        return view('search', [
            'q' => $query,
            'results' => $results,
            'scores' => $scores,
            'usedVectorSearch' => $usedVectorSearch,
        ]);
    }
}
