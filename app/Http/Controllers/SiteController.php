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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Hotel Growth Dashboard',
                'category' => 'Hospitality',
                'blurb' => 'Folio, Room, Checked in, Priority, Tax, Sequence',
                'body' => 'Swiftmill records Hotel Growth Dashboard for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Hotel Growth Dashboard',
                'category' => 'Hospitality',
                'blurb' => 'Guest, Folio, Nights, Priority, Quantity, Approved',
                'body' => 'Swiftmill records Accounts · Hotel Growth Dashboard for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Swiftmill',
                'category' => 'Hospitality',
                'blurb' => 'Money record, Due, Paid, Method, Reference, Approved',
                'body' => 'Swiftmill records Money · Swiftmill for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Warsaw',
                'category' => 'Hospitality',
                'blurb' => 'Person, Hourly rate, Station, Skill, Review, Crew note',
                'body' => 'Swiftmill records Crew · Warsaw for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Hotel Growth Dashboard',
                'category' => 'Hospitality',
                'blurb' => 'Supplier, Last cost, Lead days, Preferred, Tax number, Currency',
                'body' => 'Swiftmill records Suppliers · Hotel Growth Dashboard for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Swiftmill',
                'category' => 'Hospitality',
                'blurb' => 'Entry, Location, Closed, Minutes, Cost impact, Visible to the team',
                'body' => 'Swiftmill records Diary · Swiftmill for Hotel Growth Dashboard in Warsaw.',
                'image' => '',
            ],
        ];
    }
}
