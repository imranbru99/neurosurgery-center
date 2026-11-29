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
                'phone' => '(312) 555-0963',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cranorans.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0963',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@cranorans.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0963',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cranora Neurosurgery',
            'company_phone' => '(312) 555-0963',
            'company_email' => 'hello@cranorans.example',
            'whatsapp' => '13125550963',
            'service_area' => 'Chicago, Evanston, Oak Park & Chicagoland',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cranial Tumor Pathway', 'sku' => 'CN-CRA', 'category' => 'service', 'unit_cost' => 360, 'unit_price' => 18500, 'stock_qty' => 999],
            ['name' => 'Spine Decompression/Fusion', 'sku' => 'CN-SPI', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 14200, 'stock_qty' => 999],
            ['name' => 'Stereotactic Navigation OR', 'sku' => 'CN-NAV', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Shunt / Hydrocephalus Care', 'sku' => 'CN-SHU', 'category' => 'service', 'unit_cost' => 240, 'unit_price' => 9800, 'stock_qty' => 999],
            ['name' => 'Trigeminal / Pain Neurosurgery', 'sku' => 'CN-PAI', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 7600, 'stock_qty' => 999],
            ['name' => 'ICU Step-Down Coord', 'sku' => 'CN-ICU', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Navigation Tracker Kit', 'sku' => 'CN-TRK', 'category' => 'supplies', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Cranial Closure Pack', 'sku' => 'CN-CLS', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 24],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(312) 555-7801', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '259 E Erie St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah@evanstonneuro.example', 'phone' => '(847) 555-7810', 'company' => 'Evanston Neuro Partners', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '2650 Ridge Ave'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@oakparkspine.org', 'phone' => '(708) 555-7899', 'company' => 'Oak Park Spine Network', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '3 Erie Ct'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@example.com', 'phone' => '(773) 555-4188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2300 N Lincoln Ave'],
            ['name' => 'Mia Chen', 'email' => 'mia@loopneuro.example', 'phone' => '(312) 555-4177', 'company' => 'Loop Neurosurgery Group', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '233 N Michigan Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Cranial pathway — Morales', 'service_type' => 'cranial', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 18500],
            ['customer' => 1, 'title' => 'Spine fusion — Evanston Neuro', 'service_type' => 'spine', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 14200],
            ['customer' => 2, 'title' => 'Navigation OR — Oak Park Spine', 'service_type' => 'navigation', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Shunt revision — Brooks', 'service_type' => 'shunt', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 9800, 'final_amount' => 9800],
            ['customer' => 4, 'title' => 'ICU step-down — Loop Neuro', 'service_type' => 'icu', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Cranora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Tumor board — Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'board',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Spine OR — Evanston Neuro'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'or',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Navigation Kits Belong on the OR Board',
                'excerpt' => 'Missing trackers delay incision.',
                'cover' => 'https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cranora verifies kits before every guided case.",
            ],
            [
                'title' => 'Imaging Boards Referring Teams Can Follow',
                'excerpt' => 'MRI dates drive tumor pathways.',
                'cover' => 'https://images.unsplash.com/photo-1527689368864-3a821dbccc34?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach imaging clocks to the cranial job.",
            ],
            [
                'title' => 'ICU Step-Down Without Mystery Beds',
                'excerpt' => 'Floor transfers need ETAs.',
                'cover' => 'https://images.unsplash.com/photo-1516302752625-fcc3c50ae61f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Step-down slots publish bed windows beside invoices.",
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
            ['category' => 'issues', 'title' => 'Navigation kit unavailable day-of', 'body' => "1. Pause OR start.
2. Confirm kit board.
3. Source alternate or reschedule.
4. Note on case job."],
            ['category' => 'issues', 'title' => 'Closure pack stock low', 'body' => "Check open cranial cases. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First neurosurgery consult checklist', 'body' => "1. Bring MRI/CT discs.
2. List medications and anticoagulants.
3. Note neuro deficits timeline.
4. Confirm support person."],
            ['category' => 'guides', 'title' => 'From consult to ICU step-down', 'body' => "Consult.
Imaging.
OR.
ICU.
Step-down.
Follow-up.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create neurosurgery cases.
3. Schedule OR/ICU.
4. Track navigation kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'OR block double-booked', 'body' => "Check appointment board for overlapping rooms. Move elective spines."],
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
    }
}
