<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Hero;
use App\Models\Client;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\AboutPage;  
use Illuminate\Http\Request;

  

class FrontController extends Controller
{
    // Mengarahkan ke halaman Beranda
    public function home()
    {
        // 1. Mengambil data hero slider yang aktif
        $heroes = Hero::where('is_active', 1)
                      ->orderBy('order_position', 'asc')
                      ->get();

        // 2. Mengambil data logo klien yang aktif
        $clients = Client::where('is_active', 1)
                       ->orderBy('order_position', 'asc')
                       ->get();

        // 3. Mengambil data Layanan Utama yang aktif
        $services = Service::where('is_active', 1)
                         ->orderBy('order_position', 'asc')
                         ->get();
        

        // 4. Mengambil data Portofolio yang aktif
       $portfolios = Portfolio::where('is_active', 1)
                            ->latest()
                            ->take(3) // Ambil 3 karya terbaru saja untuk beranda
                            ->orderBy('order_position', 'asc')
                            ->get();

        // 5. Mengambil data Testimoni / Review Klien yang aktif
        $testimonials = Testimonial::where('is_active', 1)
                                   ->orderBy('order_position', 'asc')
                                   ->get();

        // 6. Mengambil 3 Artikel (Post) terbaru yang sudah dipublikasi
        $latestPosts = Post::with(['author', 'category'])
                           ->where('status', 'published')
                           ->orderBy('created_at', 'desc')
                           ->take(3)
                           ->get();
        
        // Mengirimkan semua variabel ke view home
        return view('home', compact('heroes', 'clients', 'services', 'portfolios', 'testimonials', 'latestPosts'));
    }

    // Mengarahkan ke halaman Tentang Kami
    public function about()
    {
        $about = AboutPage::first();
        return view('front.about', compact('about'));
    }

    // Mengarahkan ke halaman Portofolio
    public function porto()
    {
        $services = Service::where('is_active', 1)
            ->orderBy('order_position', 'asc')
            ->get();

        $portfolios = Portfolio::where('is_active', 1)
            ->orderBy('order_position', 'asc')
            ->get();

        return view('front.porto', compact('services', 'portfolios'));
    }

    // Mengarahkan ke halaman Layanan & Portofolio
    public function services()
    {
        $portfolios = Portfolio::where('is_active', 1)->orderBy('order_position', 'asc')->get();
        $services = Service::where('is_active', 1)->orderBy('order_position', 'asc')->get();
        
        return view('front.services', compact('portfolios', 'services'));
    }

    // Menampilkan daftar artikel (Blog Index)
    public function blogIndex()
    {
        $posts = Post::with(['category', 'author'])
            ->where('status', 'published')
            ->latest()
            ->paginate(6);

        return view('front.blog.index', compact('posts')); // Sesuaikan path view Anda
    }

    public function blogShow($slug)
    {
        $post = Post::with(['category', 'author'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Artikel terkait (kategori sama, kecuali artikel yang sedang dibuka)
        $relatedPosts = Post::with(['category', 'author'])
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->when($post->category_id, function ($query) use ($post) {
                $query->where('category_id', $post->category_id);
            })
            ->latest()
            ->take(3)
            ->get();

        return view('front.blog.show', compact('post', 'relatedPosts'));
    }
    public function serviceShow($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', 1)
            ->with(['packages' => function ($query) {
                $query->where('is_active', 1)
                      ->orderBy('order_position', 'asc');
            }])
            ->firstOrFail();

        $otherServices = Service::where('is_active', 1)
            ->where('id', '!=', $service->id)
            ->orderBy('order_position', 'asc')
            ->get();

        // Filter portofolio berdasarkan kategori yang sesuai dengan judul layanan
        $relatedPortfolios = Portfolio::where('is_active', 1)
            ->where(function ($query) use ($service) {
                $query->where('category', 'LIKE', '%' . $service->title . '%')
                      ->orWhere('title', 'LIKE', '%' . $service->title . '%');
            })
            ->orderBy('order_position', 'asc')
            ->take(6)
            ->get();

        return view('front.service-detail', compact('service', 'otherServices', 'relatedPortfolios'));
    }
    
}