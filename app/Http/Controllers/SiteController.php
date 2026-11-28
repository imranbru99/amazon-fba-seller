<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Fulfillnest will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'listing-launches' => [
                'title' => 'Listing Launches',
                'summary' => 'New ASIN go-lives with content checklists and launch inventory plans.',
                'body' => 'Fulfillnest stores launch checklists and initial inbound IDs on the ASIN record.',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80',
            ],
            'fba-restocks' => [
                'title' => 'FBA Restocks',
                'summary' => 'Reorder points, carton plans, and shipment creation tracked end to end.',
                'body' => 'Restock jobs include supplier ETAs and FC destination notes before trucks leave.',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80',
            ],
            'returns-triage' => [
                'title' => 'Returns Triage',
                'summary' => 'Customer return dispositions: sellable, salvage, or dispose.',
                'body' => 'Triage tickets photograph units before they re-enter sellable inventory.',
                'image' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80',
            ],
            'supplier-coordination' => [
                'title' => 'Supplier Coordination',
                'summary' => 'PO follow-ups, QC photos, and lead-time notes with factories and domestic vendors.',
                'body' => 'Supplier jobs store PO numbers and QC evidence on the order.',
                'image' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1600&q=80',
            ],
            'prep-labeling' => [
                'title' => 'Prep & Labeling',
                'summary' => 'FNSKU labeling, poly-bagging, and carton manifests for FBA inbound.',
                'body' => 'Prep appointments book against station capacity with unit counts on the job.',
                'image' => 'https://images.unsplash.com/photo-1605745341112-859df0dd4699?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-overflow' => [
                'title' => 'Wholesale Overflow',
                'summary' => 'B2B overflow when FBA capacity or seasonality needs a second channel.',
                'body' => 'Wholesale packs reuse catalog SKUs with separate invoice and ship windows.',
                'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
