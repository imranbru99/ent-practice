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
                'phone' => '(612) 555-0179',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@resonanceent.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0179',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@resonanceent.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0179',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Resonance ENT Clinic',
            'company_phone' => '(612) 555-0179',
            'company_email' => 'hello@resonanceent.example',
            'whatsapp' => '16125550179',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities metro',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'ENT New Patient Consult', 'sku' => 'ENT-NEW', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Sinus Follow-Up Visit', 'sku' => 'ENT-SIN', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Ear Procedure Package', 'sku' => 'ENT-EAR', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Throat Evaluation', 'sku' => 'ENT-THR', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Allergy-Related ENT Visit', 'sku' => 'ENT-ALG', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 170, 'stock_qty' => 999],
            ['name' => 'Procedure Instrument Kit', 'sku' => 'EQ-KIT', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Nasal Rinse Supply Pack', 'sku' => 'SUP-RINSE', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 150],
            ['name' => 'Pediatric ENT Visit', 'sku' => 'ENT-PED', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 190, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Olson', 'email' => 'nina@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55402', 'address' => '100 S 5th St'],
            ['name' => 'Derek Berg', 'email' => 'derek@stpaulclinics.com', 'phone' => '(612) 555-3310', 'company' => 'St. Paul Partner Clinics', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '360 N Robert St'],
            ['name' => 'Amira Hassan', 'email' => 'ops@bloomingtonfamilies.example', 'phone' => '(612) 555-3399', 'company' => 'Bloomington Families', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 Penn Ave S'],
            ['name' => 'Chris Mueller', 'email' => 'chris.mueller@example.com', 'phone' => '(612) 555-3188', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2900 Lyndale Ave S'],
            ['name' => 'Paula Bergstrom', 'email' => 'paula@twincitieshr.com', 'phone' => '(612) 555-3177', 'company' => 'Twin Cities HR', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '250 Marquette Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sinus pathway — Nina Olson', 'service_type' => 'sinus', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 640],
            ['customer' => 1, 'title' => 'Ear procedure — St. Paul partner', 'service_type' => 'ear', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 1950],
            ['customer' => 2, 'title' => 'Pediatric ENT — Bloomington', 'service_type' => 'pediatric', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 380],
            ['customer' => 3, 'title' => 'Throat eval — Chris', 'service_type' => 'throat', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 370, 'final_amount' => 360],
            ['customer' => 4, 'title' => 'Allergy-related ENT — HR group', 'service_type' => 'allergy', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 510, 'final_amount' => 500],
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
                    'notes' => 'Seeded demo job for Resonance ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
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
            ['title' => 'Sinus consult — Nina Olson'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sinus',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Ear procedure — Derek Berg'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'ear',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Sinus Symptoms That Deserve an ENT Visit',
                'excerpt' => 'Months of congestion is not just weather.',
                'cover' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1200&q=80',
                'body' => "Resonance pathways separate allergy flares from structural issues needing imaging.",
            ],
            [
                'title' => 'What Parents Should Pack for Pediatric ENT Day',
                'excerpt' => 'Comfort items and question lists beat last-minute panic.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "We send prep notes so caregivers know what to expect.",
            ],
            [
                'title' => 'Ear Procedure Follow-Up Without Guesswork',
                'excerpt' => 'Water precautions and pain windows should be written.',
                'cover' => 'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Post-op instructions live on the case so after-hours calls stay consistent.",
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
            ['category' => 'issues', 'title' => 'Nosebleed after sinus treatment', 'body' => "1. Sit upright and pinch soft nose.
2. Avoid tipping head back.
3. Call if bleeding persists.
4. Log timing on the case."],
            ['category' => 'issues', 'title' => 'Procedure kit missing on OR morning', 'body' => "Check open jobs holding kits, pull reserve inventory, and update the procedure checklist before start."],
            ['category' => 'guides', 'title' => 'Prep for an ENT consult', 'body' => "1. List symptoms and duration.
2. Bring prior imaging CDs/reports.
3. Note allergies and meds.
4. Arrive early for paperwork."],
            ['category' => 'guides', 'title' => 'From consult to ear procedure day', 'body' => "Consult.
Consent.
Kit reserved.
Procedure scheduled.
Post-op visit.
Clearance noted."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a pathway/case.
3. Schedule consults and procedures.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: procedure-day updates."],
            ['category' => 'troubleshoot', 'title' => 'Rinse packs show zero but closet is full', 'body' => "Return supplies on completed cases. Adjust stock after count. Check open jobs holding packs."],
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
