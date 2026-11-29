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
                'phone' => '(404) 555-0200',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@skillformtraining.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0200',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'delivery@skillformtraining.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0200',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Skillform Training Co.',
            'company_phone' => '(404) 555-0200',
            'company_email' => 'hello@skillformtraining.example',
            'whatsapp' => '14045550200',
            'service_area' => 'Atlanta, Decatur, Marietta, Alpharetta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Leadership Workshop Day', 'sku' => 'CORP-LEAD', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Sales Academy Seat', 'sku' => 'CORP-SALES', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1890, 'stock_qty' => 999],
            ['name' => 'Compliance Refresher Seat', 'sku' => 'CORP-COMP', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 249, 'stock_qty' => 999],
            ['name' => 'Custom Cohort Design', 'sku' => 'CORP-DESIGN', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 6500, 'stock_qty' => 999],
            ['name' => 'On-site Facilitation Day', 'sku' => 'CORP-SITE', 'category' => 'service', 'unit_cost' => 1400, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Workbook Pack (20)', 'sku' => 'SUP-WB', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Manager Coaching Intensive', 'sku' => 'CORP-COACH', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Virtual Cohort Seat', 'sku' => 'CORP-VIRT', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 790, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rachel Kim', 'email' => 'rachel@atlantafintech.example', 'phone' => '(404) 555-3801', 'company' => 'Atlanta Fintech Co', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30326', 'address' => '3340 Peachtree Rd NE'],
            ['name' => 'James Whitaker', 'email' => 'james@decaturop.example', 'phone' => '(404) 555-3810', 'company' => 'Decatur Ops Group', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '150 E Ponce de Leon Ave'],
            ['name' => 'Amina Diallo', 'email' => 'ops@mariettamanufacturing.example', 'phone' => '(770) 555-3899', 'company' => 'Marietta Manufacturing', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '400 Powder Springs St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris.nguyen@example.com', 'phone' => '(678) 555-3188', 'company' => null, 'city' => 'Alpharetta', 'state' => 'GA', 'zip' => '30009', 'address' => '3000 Northside Pkwy'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@buckheadretail.example', 'phone' => '(404) 555-3177', 'company' => 'Buckhead Retail Partners', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30305', 'address' => '3500 Peachtree Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Leadership workshop — Atlanta Fintech', 'service_type' => 'leadership', 'status' => 'scheduled', 'sq_ft' => 16, 'quoted_amount' => 8400],
            ['customer' => 1, 'title' => 'Sales academy — Decatur Ops', 'service_type' => 'sales', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 22680],
            ['customer' => 2, 'title' => 'Compliance refresher — Marietta Mfg', 'service_type' => 'compliance', 'status' => 'quoted', 'sq_ft' => 80, 'quoted_amount' => 19920],
            ['customer' => 3, 'title' => 'Custom design — Nguyen team', 'service_type' => 'custom', 'status' => 'completed', 'sq_ft' => 24, 'quoted_amount' => 6500, 'final_amount' => 6400],
            ['customer' => 4, 'title' => 'On-site day — Buckhead Retail', 'service_type' => 'onsite', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 4800, 'final_amount' => 4800],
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
                    'notes' => 'Seeded demo job for Skillform ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Discovery call — Atlanta Fintech'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sales academy kickoff — Decatur Ops'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Scorecards Beat Happy Sheets',
                'excerpt' => 'Attendance is not learning.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => "Skillform stores pre/post measures on the engagement so Atlanta HR sees lift.",
            ],
            [
                'title' => 'Facilitator Kits That Arrive Complete',
                'excerpt' => 'Missing workbooks stall rooms.',
                'cover' => 'https://images.unsplash.com/photo-1542744173-8e2bd5376914?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inventory checkouts keep on-sites on schedule.",
            ],
            [
                'title' => 'Custom Cohorts Without Scope Creep',
                'excerpt' => 'Objectives before calendars.',
                'cover' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Design jobs lock goals before facilitator days book.",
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
            ['category' => 'issues', 'title' => 'Low post-course survey completion', 'body' => "1. Send reminder from enrollment.
2. Shorten form.
3. Offer manager nudge.
4. Log on engagement."],
            ['category' => 'issues', 'title' => 'Facilitator travel delay', 'body' => "Reschedule block; notify seats; update ERP appointment."],
            ['category' => 'guides', 'title' => 'First engagement checklist', 'body' => "1. Discovery.
2. Objectives.
3. Seat list.
4. Materials kit.
5. Kickoff."],
            ['category' => 'guides', 'title' => 'From discovery to scorecard', 'body' => "Discovery.
Design.
Facilitation.
Surveys.
Scorecard review.
Follow-up coaching."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add client accounts.
2. Create engagement jobs.
3. Schedule sessions.
4. Track workbooks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: engagements, inventory, invoices, scheduling.
Staff: session-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Workbook pack qty zero before on-site', 'body' => "Recount closet. Check open checkouts. Adjust stock and re-link SKUs."],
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
