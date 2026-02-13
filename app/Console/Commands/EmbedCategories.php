<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Services\EmbeddingService;
use Illuminate\Console\Command;

class EmbedCategories extends Command
{
    protected $signature = 'embed:categories';
    protected $description = 'Generate and store vector embeddings for categories (run after import:categories)';

    public function handle(EmbeddingService $embedding): int
    {
        if (!config('services.huggingface.key')) {
            $this->error('Set HF_API_KEY in .env');
            return 1;
        }

        $categories = Category::whereNull('embedding')->get();
        if ($categories->isEmpty()) {
            $this->info('No categories without embeddings.');
            return 0;
        }

        $bar = $this->output->createProgressBar($categories->count());
        $bar->start();

        foreach ($categories as $category) {
            $text = implode(' ', array_filter([
                $category->main_category,
                $category->sub_category,
                $category->service,
                $category->keywords,
            ]));
            $vector = $embedding->embed($text);
           
            if ($vector !== null) {
                $category->update(['embedding' => $vector]);
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Embeddings generated.');
        return 0;
    }
}
