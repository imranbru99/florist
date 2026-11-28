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

        return back()->with('success', 'Thanks! Petalforge will confirm your floral request shortly.');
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
            'custom-bouquet' => [
                'title' => 'Custom Bouquet',
                'summary' => 'Hand-tied or vase arrangements matched to color briefs.',
                'body' => 'Petalforge confirms stem availability before promising same-week palettes.',
                'image' => 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1600&q=80',
            ],
            'wedding-florals' => [
                'title' => 'Wedding Florals',
                'summary' => 'Ceremony, bouquet, and reception designs with install notes.',
                'body' => 'Wedding jobs include load-in times, vessel lists, and breakdown crews.',
                'image' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?auto=format&fit=crop&w=1600&q=80',
            ],
            'sympathy-arrangement' => [
                'title' => 'Sympathy Arrangement',
                'summary' => 'Standing sprays and soft vase pieces for services.',
                'body' => 'Sympathy orders log venue delivery windows and card messages carefully.',
                'image' => 'https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-weekly' => [
                'title' => 'Corporate Weekly',
                'summary' => 'Recurring lobby and desk flowers on a standing order.',
                'body' => 'Corporate weeks batch routes and invoice per location.',
                'image' => 'https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-install' => [
                'title' => 'Event Install',
                'summary' => 'On-site placement for dinners, launches, and parties.',
                'body' => 'Installs map tables and photo moments so nothing is left to hallway guessing.',
                'image' => 'https://images.unsplash.com/photo-1455659817273-f96807779a8a?auto=format&fit=crop&w=1600&q=80',
            ],
            'same-day-delivery' => [
                'title' => 'Same-Day Delivery',
                'summary' => 'Cutoff-based local delivery across Charleston routes.',
                'body' => 'Same-day tickets reserve cooler stock and driver slots before noon cutoffs.',
                'image' => 'https://images.unsplash.com/photo-1487412912498-0447578fcca8?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
