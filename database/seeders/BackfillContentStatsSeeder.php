<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\PopularDestination;
use App\Models\Post;
use App\Models\Recommendation;
use App\Models\TravelPackage;
use App\Models\Visitor;
use Illuminate\Database\Seeder;

class BackfillContentStatsSeeder extends Seeder
{
    public function run(): void
    {
        $postHits = [];
        $pkgHits = [];
        $destHits = [];
        $galHits = [];
        $rekomHits = [];

        $rows = Visitor::selectRaw('page_url, count(*) as total')
            ->where(function ($q) {
                $q->where('page_url', 'like', '%/blog/%')
                  ->orWhere('page_url', 'like', '%/packages/%')
                  ->orWhere('page_url', 'like', '%/destinasi/%')
                  ->orWhere('page_url', 'like', '%/galeri/%')
                  ->orWhere('page_url', 'like', '%/rekomendasi/%');
            })
            ->groupBy('page_url')
            ->get();

        foreach ($rows as $row) {
            $path = trim((string) (parse_url($row->page_url, PHP_URL_PATH) ?: ''), '/');
            $hits = (int) $row->total;

            if (preg_match('#^blog/([^/?\#]+)$#', $path, $m)) {
                $postHits[$m[1]] = ($postHits[$m[1]] ?? 0) + $hits;
            } elseif (preg_match('#^packages/([^/?\#]+)$#', $path, $m)) {
                $pkgHits[$m[1]] = ($pkgHits[$m[1]] ?? 0) + $hits;
            } elseif (preg_match('#^destinasi/([^/?\#]+)$#', $path, $m)) {
                $destHits[$m[1]] = ($destHits[$m[1]] ?? 0) + $hits;
            } elseif (preg_match('#^galeri/(\d+)$#', $path, $m)) {
                $galHits[(int) $m[1]] = ($galHits[(int) $m[1]] ?? 0) + $hits;
            } elseif (preg_match('#^rekomendasi/([^/?\#]+)$#', $path, $m)) {
                $rekomHits[$m[1]] = ($rekomHits[$m[1]] ?? 0) + $hits;
            }
        }

        foreach ($postHits as $slug => $hits) {
            Post::where('slug', $slug)->where('views', '<', $hits)->update(['views' => $hits]);
        }
        foreach ($pkgHits as $slug => $hits) {
            TravelPackage::where('slug', $slug)->where('views', '<', $hits)->update(['views' => $hits]);
        }
        foreach ($destHits as $slug => $hits) {
            PopularDestination::where('slug', $slug)->where('views', '<', $hits)->update(['views' => $hits]);
        }
        foreach ($galHits as $id => $hits) {
            Gallery::where('id', $id)->where('views', '<', $hits)->update(['views' => $hits]);
        }
        foreach ($rekomHits as $slug => $hits) {
            Recommendation::where('slug', $slug)->where('views', '<', $hits)->update(['views' => $hits]);
        }
    }
}
