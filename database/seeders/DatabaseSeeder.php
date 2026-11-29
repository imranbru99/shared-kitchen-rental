<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(512) 555-0217',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hearthshift.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0217',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front-desk@hearthshift.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0217',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthshift Shared Kitchen',
            'company_phone' => '(512) 555-0217',
            'company_email' => 'hello@hearthshift.example',
            'whatsapp' => '15125550217',
            'service_area' => 'Austin, Round Rock, Cedar Park & East Metro',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Prep Suite (hour)', 'sku' => 'KIT-HR-1', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 55, 'stock_qty' => 18],
            ['name' => 'Dedicated Bay (month)', 'sku' => 'KIT-BAY-M', 'category' => 'equipment', 'unit_cost' => 900, 'unit_price' => 1800, 'stock_qty' => 6],
            ['name' => 'Cold Locker (week)', 'sku' => 'KIT-CLD-W', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 85, 'stock_qty' => 40],
            ['name' => 'Dish-Pit Pack', 'sku' => 'KIT-DISH', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'After-Hours Surcharge', 'sku' => 'KIT-AH', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Facility Tour Deposit', 'sku' => 'KIT-TOUR', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Sanitizer Supply Kit', 'sku' => 'KIT-SAN', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 80],
            ['name' => 'Late Cleanup Fee', 'sku' => 'KIT-LATE', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@tacolane.example', 'phone' => '(512) 555-3301', 'company' => 'Taco Lane Trailer', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1800 E Cesar Chavez'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@eastsidebake.example', 'phone' => '(512) 555-3310', 'company' => 'Eastside Bake Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78722', 'address' => '4500 Airport Blvd'],
            ['name' => 'Priya Shah', 'email' => 'ops@hillcountrycater.example', 'phone' => '(512) 555-3399', 'company' => 'Hill Country Cater', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '2000 N IH-35'],
            ['name' => 'Devon Hale', 'email' => 'devon.hale@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '1100 Cypress Creek'],
            ['name' => 'Aisha Brooks', 'email' => 'aisha@saucecraft.example', 'phone' => '(512) 555-3177', 'company' => 'Saucecraft Hot Sauce', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '5200 S Congress'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Weekend catering prep — 12hr block', 'service_type' => 'hourly', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 660],
            ['customer' => 1, 'title' => 'Monthly bay — Eastside Bake', 'service_type' => 'monthly', 'status' => 'in_progress', 'sq_ft' => 160, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Cold locker — sauce batch week', 'service_type' => 'cold', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 85],
            ['customer' => 3, 'title' => 'Dish-pit after wedding load', 'service_type' => 'dish', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 105, 'final_amount' => 105],
            ['customer' => 4, 'title' => 'Overnight bake block', 'service_type' => 'afterhours', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 440, 'final_amount' => 420],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Hearthshift ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Suite A check-in — Taco Lane'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'checkin',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tour — Hill Country Cater'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Cleanup Buffers Protect Shared Kitchens',
                'excerpt' => 'The next maker inherits your timeline — pad the calendar.',
                'cover' => 'https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hearthshift builds cleanup into every block so deposits are not spent arguing over sticky pans.",
            ],
            [
                'title' => 'Cold Lockers That Match Production Cadence',
                'excerpt' => 'Weekly locker rentals beat stuffing a home fridge.',
                'cover' => 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We key lockers to booking windows so overnight product is not stranded after late blocks.",
            ],
            [
                'title' => 'When Hourly Blocks Should Become a Dedicated Bay',
                'excerpt' => 'Shelf chaos is a signal you outgrew drop-in hours.',
                'cover' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Monthly bays reserve preferred windows and labeled shelving for brands ready to scale.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Previous renter left dirty suite', 'body' => "1. Photo the suite.
2. Pause deposit release.
3. Charge late cleanup if needed.
4. Reset sanitizer logs before next check-in."],
            ['category' => 'issues', 'title' => 'Cold locker access denied after hours', 'body' => "Confirm after-hours flag on the booking, verify PIN, and log emergency contact if override is required."],
            ['category' => 'guides', 'title' => 'First booking checklist', 'body' => "1. Complete facility tour.
2. Upload food permit notes.
3. Reserve block + cleanup buffer.
4. Assign locker if needed."],
            ['category' => 'guides', 'title' => 'From tour to monthly bay', 'body' => "Tour.
Deposit.
Hourly trials.
Dedicated bay invoice.
Shelf labels.
Preferred windows."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create kitchen bookings.
3. Schedule check-ins.
4. Track suite inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, lockers, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Suite shows free but door code active', 'body' => "Close leftover bookings. Clear after-hours flags. Re-sync PIN from the job record."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
