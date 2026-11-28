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

        return back()->with('success', 'Thanks! Hearthshift will follow up within one business day.');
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
            'hourly-prep-suite' => [
                'title' => 'Hourly Prep Suite',
                'summary' => 'Booked prep tables, range access, and cleanup buffers for short production runs.',
                'body' => 'Choose a suite, set your block with cleanup padding, and check in with locker notes. Hearthshift logs equipment used so the next maker starts clean.',
                'image' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80',
            ],
            'monthly-dedicated-bay' => [
                'title' => 'Monthly Dedicated Bay',
                'summary' => 'Reserved bay with shelf space for brands ready to scale beyond hourly drops.',
                'body' => 'Dedicated bays include labeled shelving, preferred calendar windows, and a monthly invoice cadence that matches production rhythm.',
                'image' => 'https://images.unsplash.com/photo-1600565193348-f74bd3bb3b8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'cold-storage-locker' => [
                'title' => 'Cold Storage Locker',
                'summary' => 'Reach-in and walk-in locker rentals keyed to your booking calendar.',
                'body' => 'Lockers track temperature zones and access windows so product is not stranded after a late block.',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80',
            ],
            'dish-pit-pack' => [
                'title' => 'Dish-Pit Pack',
                'summary' => 'Shared dish machine time, racks, and sanitizer logs for post-service cleanup.',
                'body' => 'Dish packs schedule pit windows so catering returns do not block the next suite.',
                'image' => 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1600&q=80',
            ],
            'after-hours-access' => [
                'title' => 'After-Hours Access',
                'summary' => 'Supervised late blocks for overnight bake and catering loads.',
                'body' => 'After-hours jobs require deposit holds and emergency contacts on the booking record.',
                'image' => 'https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80',
            ],
            'facility-tour' => [
                'title' => 'Facility Tour',
                'summary' => 'Walk suites, lockers, and loading before you commit to a deposit.',
                'body' => 'Tours map suite sizes, power, and parking so makers book the right bay the first time.',
                'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
