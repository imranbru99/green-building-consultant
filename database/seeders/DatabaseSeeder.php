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
                'phone' => '(503) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@canopyforge.com'],
            [
                'name' => 'Ivy Langston',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisor@canopyforge.com'],
            [
                'name' => 'Theo Park',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0169',
            ]
        )->syncRoles(['staff']);

        $settings = array (
  'company_name' => 'CanopyForge Consultants',
  'company_phone' => '(503) 555-0167',
  'company_email' => 'hello@canopyforge.com',
  'whatsapp' => '15035550167',
  'service_area' => 'Portland, Beaverton, Bend, Eugene & Willamette Valley',
  'tax_rate' => '0.00',
);
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = array (
  0 => 
  array (
    'name' => 'Materials Reference Binder Kit',
    'sku' => 'LIB-MAT-1',
    'category' => 'library',
    'unit_cost' => 120,
    'unit_price' => 0,
    'stock_qty' => 12,
    'unit' => 'kit',
  ),
  1 => 
  array (
    'name' => 'IAQ Sensor Loaner Pack',
    'sku' => 'EQ-IAQ-3',
    'category' => 'equipment',
    'unit_cost' => 210,
    'unit_price' => 0,
    'stock_qty' => 6,
    'unit' => 'pack',
  ),
  2 => 
  array (
    'name' => 'Charrette Facilitation Kit',
    'sku' => 'KIT-CHR-1',
    'category' => 'supplies',
    'unit_cost' => 55,
    'unit_price' => 0,
    'stock_qty' => 8,
    'unit' => 'kit',
  ),
  3 => 
  array (
    'name' => 'Strategy Charrette (Half Day)',
    'sku' => 'SVC-CHR-H',
    'category' => 'service',
    'unit_cost' => 400,
    'unit_price' => 3200,
    'stock_qty' => 999,
    'unit' => 'session',
  ),
  4 => 
  array (
    'name' => 'Materials Review Package',
    'sku' => 'SVC-MAT-1',
    'category' => 'service',
    'unit_cost' => 250,
    'unit_price' => 4800,
    'stock_qty' => 999,
    'unit' => 'engagement',
  ),
  5 => 
  array (
    'name' => 'Net-Zero Pathway Study',
    'sku' => 'SVC-NZ-1',
    'category' => 'service',
    'unit_cost' => 800,
    'unit_price' => 12500,
    'stock_qty' => 999,
    'unit' => 'study',
  ),
  6 => 
  array (
    'name' => 'IAQ Advisory Retainer (Mo)',
    'sku' => 'SVC-IAQ-M',
    'category' => 'service',
    'unit_cost' => 200,
    'unit_price' => 1800,
    'stock_qty' => 999,
    'unit' => 'month',
  ),
  7 => 
  array (
    'name' => 'Living Building Gap Analysis',
    'sku' => 'SVC-LBC-G',
    'category' => 'service',
    'unit_cost' => 600,
    'unit_price' => 9500,
    'stock_qty' => 999,
    'unit' => 'report',
  ),
);
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['is_active' => true]);
        }

        $customerRows = array (
  0 => 
  array (
    'name' => 'Mira Solano',
    'email' => 'mira@willamettearch.com',
    'phone' => '(503) 555-5501',
    'company' => 'Willamette Architecture',
    'city' => 'Portland',
    'state' => 'OR',
    'zip' => '97209',
    'address' => '421 NW 11th Ave',
  ),
  1 => 
  array (
    'name' => 'Ben Okada',
    'email' => 'ben@cascadehousing.org',
    'phone' => '(503) 555-5510',
    'company' => 'Cascade Housing Trust',
    'city' => 'Beaverton',
    'state' => 'OR',
    'zip' => '97005',
    'address' => '4755 SW Griffith Dr',
  ),
  2 => 
  array (
    'name' => 'Elena Vos',
    'email' => 'elena@uocampus.edu',
    'phone' => '(541) 555-5599',
    'company' => 'UO Campus Planning',
    'city' => 'Eugene',
    'state' => 'OR',
    'zip' => '97403',
    'address' => '1585 E 13th Ave',
  ),
  3 => 
  array (
    'name' => 'Jordan Lee',
    'email' => 'jordan.lee@example.com',
    'phone' => '(541) 555-5188',
    'company' => NULL,
    'city' => 'Bend',
    'state' => 'OR',
    'zip' => '97701',
    'address' => '920 NW Bond St',
  ),
  4 => 
  array (
    'name' => 'Sara Kim',
    'email' => 'sara@pearldev.co',
    'phone' => '(503) 555-5177',
    'company' => 'Pearl Development Co',
    'city' => 'Portland',
    'state' => 'OR',
    'zip' => '97205',
    'address' => '111 SW 5th Ave',
  ),
);
        $customers = collect($customerRows)->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = array (
  0 => 
  array (
    'customer' => 0,
    'title' => 'Pearl mixed-use strategy charrette',
    'service_type' => 'strategy',
    'status' => 'scheduled',
    'sq_ft' => 85000,
    'quoted_amount' => 6400,
  ),
  1 => 
  array (
    'customer' => 1,
    'title' => 'Beaverton multifamily materials review',
    'service_type' => 'materials',
    'status' => 'in_progress',
    'sq_ft' => 120000,
    'quoted_amount' => 9200,
  ),
  2 => 
  array (
    'customer' => 2,
    'title' => 'Eugene campus net-zero pathway',
    'service_type' => 'net_zero',
    'status' => 'quoted',
    'sq_ft' => 210000,
    'quoted_amount' => 18500,
  ),
  3 => 
  array (
    'customer' => 3,
    'title' => 'Bend residence IAQ advisory',
    'service_type' => 'iaq',
    'status' => 'completed',
    'sq_ft' => 3200,
    'quoted_amount' => 2800,
    'final_amount' => 2650,
  ),
  4 => 
  array (
    'customer' => 4,
    'title' => 'Pearl tower Living Building gap analysis',
    'service_type' => 'lbc',
    'status' => 'invoiced',
    'sq_ft' => 160000,
    'quoted_amount' => 14500,
    'final_amount' => 15200,
  ),
);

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
                    'notes' => 'Seeded demo consulting engagement for CanopyForge ERP. sq_ft stores project floor area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1 + 0), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1 + 0), 2) : 0,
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
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        $appointments = array (
  0 => 
  array (
    'title' => 'Strategy charrette — Pearl mixed-use',
    'customer' => 0,
    'project' => 0,
    'type' => 'workshop',
    'add_days' => 3,
    'start_h' => 9,
    'start_m' => 0,
    'end_h' => 13,
    'end_m' => 0,
    'status' => 'scheduled',
  ),
  1 => 
  array (
    'title' => 'Materials workshop — Beaverton',
    'customer' => 1,
    'project' => 1,
    'type' => 'workshop',
    'add_days' => 7,
    'start_h' => 10,
    'start_m' => 0,
    'end_h' => 12,
    'end_m' => 30,
    'status' => 'confirmed',
  ),
);
        foreach ($appointments as $a) {
            Appointment::query()->updateOrCreate(
                ['title' => $a['title']],
                [
                    'customer_id' => $customers[$a['customer']]->id,
                    'project_id' => $projectModels[$a['project']]->id,
                    'type' => $a['type'],
                    'starts_at' => now()->addDays($a['add_days'])->setTime($a['start_h'], $a['start_m']),
                    'ends_at' => now()->addDays($a['add_days'])->setTime($a['end_h'], $a['end_m']),
                    'status' => $a['status'],
                    'location' => $customers[$a['customer']]->address,
                ]
            );
        }

        $posts = array (
  0 => 
  array (
    'title' => 'Setting Net-Zero Goals Before Schematic Design',
    'excerpt' => 'Load targets decided late become expensive electrification regrets.',
    'cover' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1400&q=80',
    'body' => 'CanopyForge pushes reduction-first conversations into programming. Envelope and orientation decisions lock more savings than late panel count debates.

Bring utility rate context and occupancy schedules into the first charrette.',
  ),
  1 => 
  array (
    'title' => 'Materials Specs That Survive Oregon Procurement',
    'excerpt' => 'Low-carbon products only help if they can be purchased and installed on schedule.',
    'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1400&q=80',
    'body' => 'We pair chemistry and carbon screens with local distributor checks. Alternates are documented early so GCs are not improvising mid-buyout.',
  ),
  2 => 
  array (
    'title' => 'IAQ Basics for Pacific Northwest Schools',
    'excerpt' => 'Ventilation and filtration upgrades beat perfume-level finish marketing.',
    'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80',
    'body' => 'Measure first where possible, then prioritize outdoor air delivery and filtration. Finish chemistry matters — but airflow failures dominate complaint calls.',
  ),
);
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

        $articles = array (
  0 => 
  array (
    'category' => 'issues',
    'title' => 'Owner goals conflict with budget after DD',
    'body' => '1. Reopen the priority matrix with the owner.
2. Separate must-have performance from aspirational plaques.
3. Re-estimate the top three interventions.
4. Document the revised pathway in the engagement notes.',
  ),
  1 => 
  array (
    'category' => 'issues',
    'title' => 'Specified product discontinued mid-buyout',
    'body' => 'Pull approved alternates from the materials memo. Confirm carbon/chemistry parity. Issue a substitution log entry before GC procurement.',
  ),
  2 => 
  array (
    'category' => 'guides',
    'title' => 'How to prepare for a green building charrette',
    'body' => 'Bring program, budget, utility data, and decision-makers. Share previous studies. Decide who can approve goal changes in the room.',
  ),
  3 => 
  array (
    'category' => 'guides',
    'title' => 'Consulting timeline from proposal to roadmap',
    'body' => 'Week 0: Proposal.
Week 1: Kickoff + data request.
Week 2: Charrette.
Weeks 3–4: Strategy memo and roadmap.',
  ),
  4 => 
  array (
    'category' => 'admin',
    'title' => 'Admin ERP quick start',
    'body' => 'Login at /admin with admin@example.com / password.
1. Add clients in CRM.
2. Create a Project with service type and quote.
3. Schedule workshops.
4. Invoice retainers and milestones.
5. Use AI Studio for drafts.
6. Update Settings for phone, WhatsApp, and tax.',
  ),
  5 => 
  array (
    'category' => 'admin',
    'title' => 'Roles: Admin, Manager, Staff',
    'body' => 'Admin: full ERP + settings + users.
Manager: projects, library, invoices, scheduling.
Staff: engagement updates and appointment notes.
Assign roles on the Users resource.',
  ),
  6 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'IAQ loaner sensors offline after workshop',
    'body' => 'Check batteries and Wi-Fi. Re-pair devices. Download buffered data if available. Log equipment status before the next loan.',
  ),
  7 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'Chatbot giving demo answers only',
    'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache.',
  ),
);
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
