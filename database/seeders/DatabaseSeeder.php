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
                'phone' => '(843) 555-0714',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@petalforgeflorist.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0714',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@petalforgeflorist.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0714',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Petalforge Florist',
            'company_phone' => '(843) 555-0714',
            'company_email' => 'hello@petalforgeflorist.example',
            'whatsapp' => '18435550714',
            'service_area' => 'Charleston, Mount Pleasant, Summerville, Folly Beach & surrounding Lowcountry',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Custom Bouquet — Classic', 'sku' => 'FL-BQ-C', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Wedding Floral Package', 'sku' => 'FL-WED', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Sympathy Standing Spray', 'sku' => 'FL-SYM', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Corporate Weekly Desk', 'sku' => 'FL-COR', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Event Install Half-Day', 'sku' => 'FL-INS', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Rose Lot — Red (25)', 'sku' => 'STEM-RR', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Greenery Bucket', 'sku' => 'STEM-GR', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Glass Vase — Mid', 'sku' => 'VAS-MID', 'category' => 'merchandise', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Bennett', 'email' => 'claire.bennett@example.com', 'phone' => '(843) 555-8401', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '40 Broad St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@lowcountryevents.example', 'phone' => '(843) 555-8410', 'company' => 'Lowcountry Events', 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '1000 Johnnie Dodds Blvd'],
            ['name' => 'Riley Soto', 'email' => 'riley.soto@example.com', 'phone' => '(843) 555-8499', 'company' => null, 'city' => 'Summerville', 'state' => 'SC', 'zip' => '29483', 'address' => '200 S Main St'],
            ['name' => 'Hannah Brooks', 'email' => 'ops@follybeachinn.example', 'phone' => '(843) 555-8488', 'company' => 'Folly Beach Inn', 'city' => 'Folly Beach', 'state' => 'SC', 'zip' => '29439', 'address' => '1 Center St'],
            ['name' => 'Theo Nguyen', 'email' => 'theo.nguyen@example.com', 'phone' => '(843) 555-8477', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '600 King St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Custom bouquet — Bennett', 'service_type' => 'bouquet', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 65],
            ['customer' => 1, 'title' => 'Wedding florals — Lowcountry Events', 'service_type' => 'wedding', 'status' => 'in_progress', 'sq_ft' => 200, 'quoted_amount' => 1800],
            ['customer' => 2, 'title' => 'Sympathy spray — Soto', 'service_type' => 'sympathy', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 145],
            ['customer' => 3, 'title' => 'Corporate weekly — Folly Beach Inn', 'service_type' => 'corporate', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 384, 'final_amount' => 384],
            ['customer' => 4, 'title' => 'Event install — Nguyen dinner', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Petalforge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Bouquet pickup — Claire Bennett'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wedding install — Lowcountry Events'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Same-Day Florals Need Cooler Truth',
                'excerpt' => 'Do not promise stems you do not have.',
                'cover' => 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1200&q=80',
                'body' => "Petalforge reserves lots when orders confirm so noon cutoffs stay honest.",
            ],
            [
                'title' => 'Wedding Installs Are Logistics Jobs',
                'excerpt' => 'Load-in times belong on the ticket.',
                'cover' => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vessel lists and breakdown crews live beside the design brief.",
            ],
            [
                'title' => 'Sympathy Deliveries Deserve Quiet Windows',
                'excerpt' => 'Venue timing matters.',
                'cover' => 'https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log service hours and card messages carefully before drivers leave.",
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
            ['category' => 'issues', 'title' => 'Stem substitution after cooler shortfall', 'body' => "1. Call client with options.
2. Note approval.
3. Update order SKU.
4. Adjust invoice if needed."],
            ['category' => 'issues', 'title' => 'Wedding install running late', 'body' => "Notify planner, resequence tables, and document new load-in on the job."],
            ['category' => 'guides', 'title' => 'How to brief a custom bouquet', 'body' => "1. Color preferences.
2. Occasion.
3. Delivery address.
4. Allergy notes."],
            ['category' => 'guides', 'title' => 'From order to delivery window', 'body' => "Brief.
Reserve stems.
Design.
QC photo.
Route.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create floral orders.
3. Schedule installs/pickups.
4. Track stem inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: design updates and delivery status."],
            ['category' => 'troubleshoot', 'title' => 'Delivery route missing driver slot', 'body' => "Open appointment, assign route block, confirm cooler pull list, then resave."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
