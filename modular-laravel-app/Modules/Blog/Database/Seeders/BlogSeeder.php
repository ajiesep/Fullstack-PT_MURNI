<?php

namespace Modules\Blog\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Blog\Models\BlogCategory;
use Modules\Blog\Models\BlogPost;
use App\Models\User;

class BlogSeeder extends Seeder
{
    
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest technology news and updates',
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Web development tutorials and tips',
            ],
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'Laravel framework tutorials and news',
            ],
            [
                'name' => 'News',
                'slug' => 'news',
                'description' => 'General news and announcements',
            ],
        ];

        foreach ($categories as $category) {
            BlogCategory::firstOrCreate(['slug' => $category['slug']], $category);
        }

        $author = User::where('email', 'admin@example.com')->first();
        if (!$author) {
            $author = User::first();
        }

        $posts = [
            [
                'title' => 'Welcome to Our Modular Laravel Application',
                'slug' => 'welcome-to-our-modular-laravel-application',
                'content' => '<p>Welcome to our new modular Laravel application! This is a powerful, flexible system built with Laravel that allows you to enable and disable modules dynamically.</p><p>Our application features:</p><ul><li>Modular architecture</li><li>Role-based permissions</li><li>Admin panel</li><li>Responsive design</li></ul><p>We hope you enjoy using this application!</p>',
                'excerpt' => 'Welcome to our new modular Laravel application! This is a powerful, flexible system built with Laravel.',
                'status' => 'published',
                'is_featured' => true,
                'category_id' => BlogCategory::where('slug', 'news')->first()->id,
                'author_id' => $author->id,
                'published_at' => now(),
                'meta_title' => 'Welcome to Our Modular Laravel Application',
                'meta_description' => 'Welcome to our new modular Laravel application! This is a powerful, flexible system built with Laravel.',
            ],
            [
                'title' => 'Getting Started with Laravel Modules',
                'slug' => 'getting-started-with-laravel-modules',
                'content' => '<p>Laravel modules are a great way to organize your application code. In this post, we\'ll explore how to create and manage modules in Laravel.</p><p>A module typically contains:</p><ul><li>Controllers</li><li>Models</li><li>Views</li><li>Routes</li><li>Migrations</li><li>Service Providers</li></ul><p>Each module is self-contained and can be enabled or disabled independently.</p>',
                'excerpt' => 'Laravel modules are a great way to organize your application code. Learn how to create and manage modules.',
                'status' => 'published',
                'is_featured' => true,
                'category_id' => BlogCategory::where('slug', 'laravel')->first()->id,
                'author_id' => $author->id,
                'published_at' => now()->subDays(1),
                'meta_title' => 'Getting Started with Laravel Modules',
                'meta_description' => 'Laravel modules are a great way to organize your application code. Learn how to create and manage modules.',
            ],
            [
                'title' => 'Building Responsive Web Applications',
                'slug' => 'building-responsive-web-applications',
                'content' => '<p>Responsive web design is essential in today\'s mobile-first world. In this article, we\'ll discuss best practices for building responsive web applications.</p><p>Key principles include:</p><ul><li>Mobile-first approach</li><li>Flexible grid systems</li><li>Responsive images</li><li>Touch-friendly interfaces</li></ul><p>Bootstrap 5 makes it easy to create responsive layouts with its powerful grid system and components.</p>',
                'excerpt' => 'Responsive web design is essential in today\'s mobile-first world. Learn best practices for building responsive applications.',
                'status' => 'published',
                'is_featured' => false,
                'category_id' => BlogCategory::where('slug', 'web-development')->first()->id,
                'author_id' => $author->id,
                'published_at' => now()->subDays(2),
                'meta_title' => 'Building Responsive Web Applications',
                'meta_description' => 'Responsive web design is essential in today\'s mobile-first world. Learn best practices for building responsive applications.',
            ],
            [
                'title' => 'The Future of Web Development',
                'slug' => 'the-future-of-web-development',
                'content' => '<p>Web development is constantly evolving. Let\'s explore some of the trends and technologies that are shaping the future of web development.</p><p>Emerging trends include:</p><ul><li>Progressive Web Apps (PWAs)</li><li>Serverless architecture</li><li>AI and machine learning integration</li><li>WebAssembly</li><li>Micro-frontends</li></ul><p>Staying up-to-date with these trends is crucial for modern web developers.</p>',
                'excerpt' => 'Web development is constantly evolving. Explore the trends and technologies shaping the future of web development.',
                'status' => 'published',
                'is_featured' => false,
                'category_id' => BlogCategory::where('slug', 'technology')->first()->id,
                'author_id' => $author->id,
                'published_at' => now()->subDays(3),
                'meta_title' => 'The Future of Web Development',
                'meta_description' => 'Web development is constantly evolving. Explore the trends and technologies shaping the future of web development.',
            ],
            [
                'title' => 'Draft Post: Upcoming Features',
                'slug' => 'draft-post-upcoming-features',
                'content' => '<p>This is a draft post about upcoming features in our application. This post is not yet published and won\'t be visible to regular users.</p>',
                'excerpt' => 'This is a draft post about upcoming features in our application.',
                'status' => 'draft',
                'is_featured' => false,
                'category_id' => BlogCategory::where('slug', 'news')->first()->id,
                'author_id' => $author->id,
                'published_at' => null,
                'meta_title' => 'Draft Post: Upcoming Features',
                'meta_description' => 'This is a draft post about upcoming features in our application.',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::firstOrCreate(['slug' => $post['slug']], $post);
        }
    }
}