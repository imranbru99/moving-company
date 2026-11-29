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
                'phone' => '(303) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nestshiftmovers.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@nestshiftmovers.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nestshift Movers',
            'company_phone' => '(303) 555-0615',
            'company_email' => 'hello@nestshiftmovers.example',
            'whatsapp' => '13035550615',
            'service_area' => 'Denver, Boulder, Aurora, Lakewood & Front Range corridors',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Local Move — Truck Day', 'sku' => 'MV-LOC', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Long-Distance Base', 'sku' => 'MV-LD', 'category' => 'service', 'unit_cost' => 680, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Packing Day Crew', 'sku' => 'MV-PACK', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Storage Month — Pallet', 'sku' => 'MV-STOR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Moving Box Bundle', 'sku' => 'SUP-BOX', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Dolly / Strap Kit', 'sku' => 'EQ-DOL', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 20],
            ['name' => 'Furniture Disassembly Block', 'sku' => 'MV-FURN', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Downsizing Consult', 'sku' => 'MV-DOWN', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Mia Torres', 'email' => 'mia@example.com', 'phone' => '(303) 555-7501', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 15th St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@boulderlofts.example', 'phone' => '(303) 555-7510', 'company' => 'Boulder Lofts PM', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1000 Pearl St'],
            ['name' => 'Chloe Nguyen', 'email' => 'ops@aurorafamilies.org', 'phone' => '(303) 555-7599', 'company' => 'Aurora Families Co-op', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '14000 E Alameda'],
            ['name' => 'Ryan Hale', 'email' => 'ryan.hale@example.com', 'phone' => '(303) 555-7588', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '7000 W Alameda'],
            ['name' => 'Olivia Kim', 'email' => 'olivia@frontrangeoffice.example', 'phone' => '(303) 555-7577', 'company' => 'Front Range Office Moves', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '900 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Local move — Torres condo', 'service_type' => 'local', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 890],
            ['customer' => 1, 'title' => 'Packing day — Boulder Lofts', 'service_type' => 'packing', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Long-distance — Aurora Families', 'service_type' => 'longdist', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 2400],
            ['customer' => 3, 'title' => 'Storage hold — Hale lease gap', 'service_type' => 'storage', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 190, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Downsizing — Front Range Office client', 'service_type' => 'downsize', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 980, 'final_amount' => 980],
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
                    'notes' => 'Seeded demo job for Nestshift ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Walkthrough — Mia Torres'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Packing start — Boulder Lofts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'packing',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Stairs Fees Belong on the Survey, Not the Curb',
                'excerpt' => 'Walkthrough notes prevent bill shock.',
                'cover' => 'https://images.unsplash.com/photo-1600518464441-9154a4dea21b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nestshift logs elevator and stair counts before load day so invoices match the quote.",
            ],
            [
                'title' => 'Packing Days Need Box Inventories',
                'excerpt' => 'Labels beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We count rooms and fragile tags so long-distance crates match what left Denver.",
            ],
            [
                'title' => 'Storage Holds Between Leases',
                'excerpt' => 'Photos on the pallet.',
                'cover' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Short-term storage attaches inventory images so nothing disappears mid-move.",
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
            ['category' => 'issues', 'title' => 'Missing box after load day', 'body' => "1. Check inventory sheet.
2. Photo truck seal.
3. Open storage hold if used.
4. Escalate with crate ID."],
            ['category' => 'issues', 'title' => 'Stairs not on original quote', 'body' => "Re-survey access, update job notes, and issue a change order before continuing."],
            ['category' => 'guides', 'title' => 'Prep your Denver home for move day', 'body' => "1. Reserve elevator time.
2. Clear parking for the truck.
3. Label keep vs donate.
4. Share gate codes."],
            ['category' => 'guides', 'title' => 'From survey to final delivery', 'body' => "Survey.
Pack.
Load.
Transit.
Delivery.
Invoice.
Feedback."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create move jobs.
3. Schedule surveys.
4. Track boxes and dollies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: moves, inventory, invoices, scheduling.
Staff: crew updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Dolly kit shows zero on load morning', 'body' => "Check kits checked out to open moves. Return unused sets. Reorder if under threshold."],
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
