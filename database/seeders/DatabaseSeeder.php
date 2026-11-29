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
                'phone' => '(214) 555-0362',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fulfillnestbrands.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0362',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@fulfillnestbrands.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fulfillnest Brands',
            'company_phone' => '(214) 555-0362',
            'company_email' => 'hello@fulfillnestbrands.example',
            'whatsapp' => '12145550362',
            'service_area' => 'Dallas–Fort Worth prep · ships FBA nationwide · supplier coordination US & import',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'FBA Prep — per unit', 'sku' => 'FBA-PREP-1', 'category' => 'service', 'unit_cost' => 0.35, 'unit_price' => 0.85, 'stock_qty' => 9999],
            ['name' => 'FNSKU Label Roll', 'sku' => 'SUP-FNSKU', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 40],
            ['name' => 'Restock Planning Block', 'sku' => 'FBA-PLAN', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Returns Triage Batch (50)', 'sku' => 'FBA-RMA-50', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Listing Launch Package', 'sku' => 'FBA-LAUNCH', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Poly Bag Case', 'sku' => 'SUP-POLY', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Wholesale Case Credit', 'sku' => 'WH-CASE', 'category' => 'wholesale', 'unit_cost' => 80, 'unit_price' => 240, 'stock_qty' => 50],
            ['name' => 'Inbound Carton Manifest', 'sku' => 'FBA-MANIFEST', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Priya Menon', 'email' => 'priya@sunlinehome.example', 'phone' => '(214) 555-3801', 'company' => 'Sunline Home Co', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'address' => '500 Main St'],
            ['name' => 'Owen Brooks', 'email' => 'owen.brooks@example.com', 'phone' => '(214) 555-3810', 'company' => null, 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '6000 Legacy Dr'],
            ['name' => 'Hana Yoshida', 'email' => 'hana@dfwoutdoors.example', 'phone' => '(214) 555-3899', 'company' => 'DFW Outdoors', 'city' => 'Fort Worth', 'state' => 'TX', 'zip' => '76102', 'address' => '200 W 7th'],
            ['name' => 'Luis Ortega', 'email' => 'luis.ortega@example.com', 'phone' => '(214) 555-3188', 'company' => null, 'city' => 'Irving', 'state' => 'TX', 'zip' => '75038', 'address' => '2200 W Airport'],
            ['name' => 'Maya Chen', 'email' => 'maya@northtexasgoods.example', 'phone' => '(214) 555-3177', 'company' => 'North Texas Goods', 'city' => 'Arlington', 'state' => 'TX', 'zip' => '76010', 'address' => '100 Center St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Listing launch — Sunline Home', 'service_type' => 'launch', 'status' => 'scheduled', 'sq_ft' => 500, 'quoted_amount' => 4500],
            ['customer' => 1, 'title' => 'FBA restock — Brooks', 'service_type' => 'restock', 'status' => 'in_progress', 'sq_ft' => 1200, 'quoted_amount' => 2800],
            ['customer' => 2, 'title' => 'Returns triage — DFW Outdoors', 'service_type' => 'returns', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 500],
            ['customer' => 3, 'title' => 'Prep & label — Ortega inbound', 'service_type' => 'prep', 'status' => 'completed', 'sq_ft' => 800, 'quoted_amount' => 680, 'final_amount' => 670],
            ['customer' => 4, 'title' => 'Wholesale overflow — NTX Goods', 'service_type' => 'wholesale', 'status' => 'invoiced', 'sq_ft' => 96, 'quoted_amount' => 2304, 'final_amount' => 2304],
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
                    'notes' => 'Seeded demo job for Fulfillnest ERP.',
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
            ['title' => 'Launch consult — Sunline'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Prep station — Ortega'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Restocks That Start With Carton Math',
                'excerpt' => 'Shipments before hope.',
                'cover' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fulfillnest plans carton counts and FC destinations before creating inbound IDs.",
            ],
            [
                'title' => 'Returns Triage Without Silent Restocks',
                'excerpt' => 'Photos before sellable.',
                'cover' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Dispositions are written so damaged units never quietly reappear.",
            ],
            [
                'title' => 'Launch Checklists That Survive Day-One Traffic',
                'excerpt' => 'Content and inventory together.',
                'cover' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1200&q=80',
                'body' => "ASIN go-lives include inbound plans, not just listing copy.",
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
            ['category' => 'issues', 'title' => 'FBA inventory discrepancy after inbound', 'body' => "1. Pull shipment ID and carton counts.
2. Compare receiving report.
3. Open a reconciliation note.
4. Adjust sellable only after evidence."],
            ['category' => 'issues', 'title' => 'Prep backlog delaying ship date', 'body' => "Rebook station capacity, split cartons if needed, and notify the partner with a new ETA."],
            ['category' => 'guides', 'title' => 'New ASIN launch checklist', 'body' => "1. Content approved.
2. Sample QC.
3. Inbound plan.
4. Prep booking.
5. Launch inventory live."],
            ['category' => 'guides', 'title' => 'From PO to FBA check-in', 'body' => "PO.
QC photos.
Prep.
Manifest.
Ship.
Reconcile."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add partners.
2. Create a restock or launch job.
3. Schedule prep.
4. Track ASIN inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: ASINs, inbound, invoices, scheduling.
Staff: prep stations and triage updates."],
            ['category' => 'troubleshoot', 'title' => 'Sellable stock shows high but FC is low', 'body' => "Reconcile reserved vs sellable, check stranded inventory, and open a discrepancy ticket."],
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
