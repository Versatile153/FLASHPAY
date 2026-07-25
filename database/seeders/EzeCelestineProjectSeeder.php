<?php
// database/seeders/EzeCelestineProjectSeeder.php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectMaterial;
use App\Models\ProjectTimeline;
use App\Models\Task;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EzeCelestineProjectSeeder extends Seeder
{
    public function run()
    {
        // Find or create Eze Celestine
        $user = User::where('email', 'ceze46321+3@gmail.com')->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Eze Celestine',
                'email' => 'ceze46321+3@gmail.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
            $this->command->info('✅ Created user: Eze Celestine');
        } else {
            $this->command->info('✅ Found user: Eze Celestine (ID: ' . $user->id . ')');
        }

        // Delete existing projects for this user to avoid duplicates
        Project::where('user_id', $user->id)->delete();
        $this->command->info('🗑️ Removed existing projects for Eze Celestine');

        // ============================================
        // PROJECT 1: 4-Bedroom Duplex (Ongoing)
        // ============================================
        $project1 = Project::create([
            'user_id' => $user->id,
            'name' => '4-Bedroom Duplex - Guzape',
            'code' => 'PRJ2026-0001',
            'description' => 'A modern 4-bedroom duplex with 2 floors, 450 sqm, featuring contemporary design and premium finishes. Located in the heart of Guzape, Abuja.',
            'location' => 'Guzape, Abuja',
            'budget' => 85000000,
            'spent' => 54000000,
            'status' => 'ongoing',
            'start_date' => '2026-01-15',
            'deadline' => '2026-12-31',
            'metadata' => [
                'type' => 'Residential',
                'bedrooms' => 4,
                'floors' => 2,
                'size' => '450 sqm',
                'estimated_completion' => 'December 2026',
                'current_stage' => 'Roofing',
                'budget_categories' => [
                    ['name' => 'Foundation', 'budget' => 10000000, 'actual' => 9500000],
                    ['name' => 'Structure', 'budget' => 20000000, 'actual' => 21000000],
                    ['name' => 'Roofing', 'budget' => 15000000, 'actual' => 12000000],
                    ['name' => 'Finishing', 'budget' => 25000000, 'actual' => 0],
                    ['name' => 'Electrical', 'budget' => 8000000, 'actual' => 4000000],
                    ['name' => 'Plumbing', 'budget' => 7000000, 'actual' => 3000000],
                ],
                'team' => [
                    ['name' => 'Sarah Okafor', 'role' => 'Architect', 'avatar' => '👩‍🎨'],
                    ['name' => 'Dominion Nwachukwu', 'role' => 'Engineer', 'avatar' => '👨‍🔧'],
                    ['name' => 'David Adeyemi', 'role' => 'Contractor', 'avatar' => '👷'],
                    ['name' => 'Jane Kalu', 'role' => 'Quantity Surveyor', 'avatar' => '👩‍💼'],
                    ['name' => 'Michael Tunde', 'role' => 'Project Manager', 'avatar' => '👨‍💼'],
                ],
                'suppliers' => [
                    ['name' => 'Prime Axis International Ltd.', 'category' => 'Security Doors', 'status' => 'active'],
                    ['name' => 'ABC Roofing Solutions', 'category' => 'Roofing Materials', 'status' => 'active'],
                    ['name' => 'XYZ Tiles & Marble', 'category' => 'Tiles & Marble', 'status' => 'pending'],
                    ['name' => 'Dangote Cement Plc', 'category' => 'Cement', 'status' => 'active'],
                    ['name' => 'Smart Lock Hub Nigeria', 'category' => 'Security Systems', 'status' => 'active'],
                    ['name' => 'BUA Group', 'category' => 'Building Materials', 'status' => 'active'],
                ],
                'documents' => [
                    ['name' => 'Architectural Drawings - Final', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Structural Drawings - Approved', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Bill of Quantities (BOQ)', 'icon' => 'fa-file-excel'],
                    ['name' => 'Construction Contract', 'icon' => 'fa-file-word'],
                    ['name' => 'Payment Invoices - Month 1-6', 'icon' => 'fa-file-invoice'],
                    ['name' => 'Material Receipts - Q1 2026', 'icon' => 'fa-receipt'],
                    ['name' => 'Site Survey Report', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Building Permits & Approvals', 'icon' => 'fa-file-alt'],
                ],
                'expenses' => [
                    ['item' => 'Cement - 450 bags', 'amount' => 4500000],
                    ['item' => 'Security Doors (8 units)', 'amount' => 3040000],
                    ['item' => 'Labour - Site Workers', 'amount' => 1500000],
                    ['item' => 'Roofing Materials', 'amount' => 2800000],
                    ['item' => 'Electrical Cables & Accessories', 'amount' => 800000],
                    ['item' => 'Plumbing Fittings & Pipes', 'amount' => 600000],
                    ['item' => 'Structural Steel', 'amount' => 1200000],
                    ['item' => 'Sand & Gravel', 'amount' => 900000],
                ],
                'tasks' => [
                    'Order remaining 4 doors from Prime Axis International',
                    'Approve roofing quotation from ABC Roofing Solutions',
                    'Schedule site inspection for July 25, 2026',
                    'Upload latest site photos to project gallery',
                    'Review tile samples from XYZ Tiles & Marble',
                    'Finalize electrical wiring plan with engineer',
                    'Site meeting with contractor for finishing phase',
                    'Verify structural integrity of completed work',
                ],
                'events' => [
                    ['event' => 'Roofing Materials Delivery', 'date' => 'July 22, 2026'],
                    ['event' => 'Site Inspection - Progress Review', 'date' => 'July 25, 2026'],
                    ['event' => 'Contractor Progress Meeting', 'date' => 'July 27, 2026'],
                    ['event' => 'Tile Installation Commencement', 'date' => 'August 1, 2026'],
                    ['event' => 'Electrical Wiring Installation', 'date' => 'August 10, 2026'],
                    ['event' => 'Plumbing Installation Start', 'date' => 'August 15, 2026'],
                    ['event' => 'Finishing Phase Start', 'date' => 'September 1, 2026'],
                ],
                'notifications' => [
                    ['text' => 'Roofing supplier submitted a new quote - ₦12M', 'time' => '2 hours ago', 'icon' => 'new', 'iconClass' => 'fa-file-invoice'],
                    ['text' => 'New project photo uploaded by contractor - Roofing progress', 'time' => '4 hours ago', 'icon' => 'info', 'iconClass' => 'fa-camera'],
                    ['text' => 'Budget updated - ₦2.5M spent on roofing materials', 'time' => 'Yesterday', 'icon' => 'warning', 'iconClass' => 'fa-wallet'],
                    ['text' => 'Team member joined: Michael Tunde (Project Manager)', 'time' => 'Yesterday', 'icon' => 'new', 'iconClass' => 'fa-user-plus'],
                    ['text' => 'Site inspection scheduled for July 25, 2026', 'time' => '2 days ago', 'icon' => 'info', 'iconClass' => 'fa-calendar-check'],
                    ['text' => 'Structural engineer approved all completed work', 'time' => '3 days ago', 'icon' => 'info', 'iconClass' => 'fa-check-circle'],
                ],
                'comments' => [
                    ['author' => 'Sarah Okafor (Architect)', 'text' => 'Roofing specifications approved. Ready for installation. All materials meet the required standards.', 'time' => '2 days ago'],
                    ['author' => 'David Adeyemi (Contractor)', 'text' => 'Roofing materials delivery expected tomorrow morning at 8am. Site team is ready for installation.', 'time' => '1 day ago'],
                    ['author' => 'Dominion Nwachukwu (Engineer)', 'text' => 'Structural integrity check completed. All load-bearing elements are to specification. Good work!', 'time' => '3 days ago'],
                    ['author' => 'Sarah Okafor (Architect)', 'text' => 'Updated drawings for electrical layout are ready for review. Please check and provide feedback.', 'time' => '5 hours ago'],
                    ['author' => 'Jane Kalu (QS)', 'text' => 'Budget review: We are 3% under budget for this phase. Great cost management!', 'time' => '1 day ago'],
                ],
                'health_score' => 88,
                'health_alert' => 'Procurement delays detected in the Tiles category. Recommend expediting order.',
                'photos' => range(0, 4),
            ],
        ]);

        $this->command->info('✅ Created Project 1: ' . $project1->name);

        // ============================================
        // PROJECT 2: 3-Bedroom Bungalow (Ongoing)
        // ============================================
        $project2 = Project::create([
            'user_id' => $user->id,
            'name' => '3-Bedroom Bungalow - Lekki Phase 1',
            'code' => 'PRJ2026-0002',
            'description' => 'A comfortable 3-bedroom bungalow with modern amenities, spacious living area, and a beautiful garden. Located in the prestigious Lekki Phase 1, Lagos.',
            'location' => 'Lekki Phase 1, Lagos',
            'budget' => 45000000,
            'spent' => 38000000,
            'status' => 'ongoing',
            'start_date' => '2026-02-01',
            'deadline' => '2026-10-31',
            'metadata' => [
                'type' => 'Residential',
                'bedrooms' => 3,
                'floors' => 1,
                'size' => '300 sqm',
                'estimated_completion' => 'October 2026',
                'current_stage' => 'Finishing',
                'budget_categories' => [
                    ['name' => 'Foundation', 'budget' => 6000000, 'actual' => 5500000],
                    ['name' => 'Structure', 'budget' => 12000000, 'actual' => 11500000],
                    ['name' => 'Roofing', 'budget' => 8000000, 'actual' => 8000000],
                    ['name' => 'Finishing', 'budget' => 14000000, 'actual' => 13000000],
                    ['name' => 'Electrical', 'budget' => 2500000, 'actual' => 2000000],
                    ['name' => 'Plumbing', 'budget' => 2500000, 'actual' => 2000000],
                ],
                'team' => [
                    ['name' => 'Amara Eze', 'role' => 'Architect', 'avatar' => '👩‍🎨'],
                    ['name' => 'Femi Adegoke', 'role' => 'Engineer', 'avatar' => '👨‍🔧'],
                    ['name' => 'Chidi Okonkwo', 'role' => 'Contractor', 'avatar' => '👷'],
                    ['name' => 'Ngozi Ibe', 'role' => 'Interior Designer', 'avatar' => '👩‍🎨'],
                ],
                'suppliers' => [
                    ['name' => 'ABC Roofing Solutions', 'category' => 'Roofing', 'status' => 'active'],
                    ['name' => 'Premium Marble Nigeria', 'category' => 'Tiles & Marble', 'status' => 'active'],
                    ['name' => 'BUA Cement Plc', 'category' => 'Cement', 'status' => 'active'],
                    ['name' => 'Lagos Paints Ltd', 'category' => 'Paint & Finishes', 'status' => 'active'],
                    ['name' => 'Modern Furniture Co.', 'category' => 'Furniture', 'status' => 'pending'],
                ],
                'documents' => [
                    ['name' => 'Architectural Drawings - Bungalow', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Structural Drawings - Approved', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Bill of Quantities (BOQ)', 'icon' => 'fa-file-excel'],
                    ['name' => 'Construction Contract - Bungalow', 'icon' => 'fa-file-word'],
                    ['name' => 'Payment Invoices', 'icon' => 'fa-file-invoice'],
                    ['name' => 'Material Receipts', 'icon' => 'fa-receipt'],
                    ['name' => 'Interior Design Plan', 'icon' => 'fa-file-pdf'],
                ],
                'expenses' => [
                    ['item' => 'Cement - 280 bags', 'amount' => 2800000],
                    ['item' => 'Roofing Materials', 'amount' => 8000000],
                    ['item' => 'Labour - Construction Team', 'amount' => 2000000],
                    ['item' => 'Tiles & Marble', 'amount' => 3000000],
                    ['item' => 'Interior Finishing', 'amount' => 5000000],
                    ['item' => 'Electrical Wiring', 'amount' => 2000000],
                    ['item' => 'Plumbing Installation', 'amount' => 2000000],
                    ['item' => 'Paint & Finishes', 'amount' => 2500000],
                ],
                'tasks' => [
                    'Complete tile installation in all rooms',
                    'Finalize interior painting',
                    'Install light fixtures and electrical fittings',
                    'Landscaping and garden design',
                    'Final inspection and handover preparation',
                    'Install kitchen cabinets',
                    'Install bathroom fixtures',
                ],
                'events' => [
                    ['event' => 'Tile Installation Completion', 'date' => 'August 5, 2026'],
                    ['event' => 'Interior Painting Start', 'date' => 'August 15, 2026'],
                    ['event' => 'Kitchen Installation', 'date' => 'August 20, 2026'],
                    ['event' => 'Final Inspection', 'date' => 'September 1, 2026'],
                    ['event' => 'Project Handover', 'date' => 'September 15, 2026'],
                ],
                'notifications' => [
                    ['text' => 'Tile installation completed 70% - 30% remaining', 'time' => '1 day ago', 'icon' => 'info', 'iconClass' => 'fa-check-circle'],
                    ['text' => 'Painting materials delivered to site', 'time' => '2 days ago', 'icon' => 'new', 'iconClass' => 'fa-truck'],
                    ['text' => 'Interior designer submitted finishing plan', 'time' => '3 days ago', 'icon' => 'new', 'iconClass' => 'fa-file'],
                    ['text' => 'Plumbing inspection passed - all systems good', 'time' => '4 days ago', 'icon' => 'info', 'iconClass' => 'fa-check'],
                ],
                'comments' => [
                    ['author' => 'Chidi Okonkwo (Contractor)', 'text' => 'Roofing completed successfully. Moving to finishing phase this week.', 'time' => '3 days ago'],
                    ['author' => 'Amara Eze (Architect)', 'text' => 'Finishing details confirmed. Proceed with interior painting and tile installation.', 'time' => '1 day ago'],
                    ['author' => 'Ngozi Ibe (Interior Designer)', 'text' => 'Kitchen and bathroom designs finalized. Materials list shared with contractor.', 'time' => '2 days ago'],
                ],
                'health_score' => 75,
                'health_alert' => 'Finishing phase is behind schedule by 1 week. Recommend accelerating tile installation.',
                'photos' => range(0, 3),
            ],
        ]);

        $this->command->info('✅ Created Project 2: ' . $project2->name);

        // ============================================
        // PROJECT 3: Commercial Plaza (Planning)
        // ============================================
        $project3 = Project::create([
            'user_id' => $user->id,
            'name' => 'Commercial Plaza - Marina',
            'code' => 'PRJ2026-0003',
            'description' => 'A 5-storey commercial plaza with retail spaces, offices, and underground parking. Prime location at Marina, Lagos.',
            'location' => 'Marina, Lagos',
            'budget' => 150000000,
            'spent' => 1500000,
            'status' => 'planning',
            'start_date' => '2026-06-01',
            'deadline' => '2027-12-31',
            'metadata' => [
                'type' => 'Commercial',
                'bedrooms' => 0,
                'floors' => 5,
                'size' => '2500 sqm',
                'estimated_completion' => 'December 2027',
                'current_stage' => 'Planning',
                'budget_categories' => [
                    ['name' => 'Foundation', 'budget' => 25000000, 'actual' => 0],
                    ['name' => 'Structure', 'budget' => 50000000, 'actual' => 0],
                    ['name' => 'Roofing', 'budget' => 15000000, 'actual' => 0],
                    ['name' => 'Finishing', 'budget' => 40000000, 'actual' => 0],
                    ['name' => 'Electrical', 'budget' => 10000000, 'actual' => 0],
                    ['name' => 'Plumbing', 'budget' => 10000000, 'actual' => 0],
                ],
                'team' => [
                    ['name' => 'Dr. Adeyemi Bello', 'role' => 'Lead Architect', 'avatar' => '👨‍🎨'],
                    ['name' => 'Engr. Okonkwo Chukwu', 'role' => 'Structural Engineer', 'avatar' => '👨‍🔧'],
                    ['name' => 'Mr. Ibrahim Bala', 'role' => 'Project Manager', 'avatar' => '👨‍💼'],
                    ['name' => 'Ms. Funmi Ajayi', 'role' => 'Quantity Surveyor', 'avatar' => '👩‍💼'],
                    ['name' => 'Engr. Ade Ogunlade', 'role' => 'MEP Engineer', 'avatar' => '👨‍🔧'],
                ],
                'suppliers' => [
                    ['name' => 'Dangote Cement Plc', 'category' => 'Cement', 'status' => 'pending'],
                    ['name' => 'Steel Works Nigeria Ltd', 'category' => 'Structural Steel', 'status' => 'pending'],
                    ['name' => 'Eleganza Group', 'category' => 'Building Materials', 'status' => 'pending'],
                    ['name' => 'Julius Berger', 'category' => 'Construction Services', 'status' => 'pending'],
                ],
                'documents' => [
                    ['name' => 'Architectural Drawings - Draft', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Structural Calculations', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Preliminary BOQ', 'icon' => 'fa-file-excel'],
                    ['name' => 'Feasibility Study Report', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Environmental Impact Assessment', 'icon' => 'fa-file-pdf'],
                    ['name' => 'Development Permit Application', 'icon' => 'fa-file-alt'],
                ],
                'expenses' => [
                    ['item' => 'Architectural Design Fees', 'amount' => 1500000],
                    ['item' => 'Site Survey & Assessment', 'amount' => 0],
                    ['item' => 'Legal & Permit Fees', 'amount' => 0],
                ],
                'tasks' => [
                    'Complete architectural designs and 3D renderings',
                    'Obtain building permit from LASG',
                    'Finalize structural calculations and engineering analysis',
                    'Secure construction financing',
                    'Develop detailed BOQ and procurement plan',
                    'Site preparation and clearance',
                    'Engage contractors and suppliers',
                ],
                'events' => [
                    ['event' => 'Design Review Meeting', 'date' => 'August 10, 2026'],
                    ['event' => 'Permit Application Submission', 'date' => 'September 1, 2026'],
                    ['event' => 'Financing Approval', 'date' => 'October 15, 2026'],
                    ['event' => 'Construction Start', 'date' => 'January 1, 2027'],
                    ['event' => 'Foundation Laying', 'date' => 'February 15, 2027'],
                ],
                'notifications' => [
                    ['text' => 'Architectural design review scheduled for August 10', 'time' => '3 hours ago', 'icon' => 'info', 'iconClass' => 'fa-calendar'],
                    ['text' => 'Consultant team assembled - 5 experts onboard', 'time' => '1 day ago', 'icon' => 'new', 'iconClass' => 'fa-users'],
                    ['text' => 'Preliminary BOQ draft ready for review', 'time' => '2 days ago', 'icon' => 'new', 'iconClass' => 'fa-file-excel'],
                ],
                'comments' => [
                    ['author' => 'Dr. Adeyemi Bello (Lead Architect)', 'text' => 'Design phase 70% complete. 3D renderings will be ready next week.', 'time' => '2 days ago'],
                    ['author' => 'Engr. Okonkwo Chukwu', 'text' => 'Structural analysis initiated. Soil test results positive for construction.', 'time' => '1 day ago'],
                    ['author' => 'Mr. Ibrahim Bala (PM)', 'text' => 'Project timeline approved by stakeholders. Construction to begin Q1 2027.', 'time' => '3 days ago'],
                ],
                'health_score' => 95,
                'health_alert' => null,
                'photos' => range(0, 2),
            ],
        ]);

        $this->command->info('✅ Created Project 3: ' . $project3->name);

        // ============================================
        // Create materials for each project
        // ============================================

        $materials = [
            $project1->id => [
                ['name' => 'Cement', 'quantity' => 500, 'unit' => 'bags', 'purchased' => 450, 'unit_price' => 8500],
                ['name' => 'Security Doors', 'quantity' => 12, 'unit' => 'units', 'purchased' => 8, 'unit_price' => 380000],
                ['name' => 'Tiles', 'quantity' => 1200, 'unit' => 'sqm', 'purchased' => 700, 'unit_price' => 8500],
                ['name' => 'Roofing Materials', 'quantity' => 100, 'unit' => '%', 'purchased' => 60, 'unit_price' => 150000],
                ['name' => 'Plumbing Fittings', 'quantity' => 50, 'unit' => 'sets', 'purchased' => 20, 'unit_price' => 25000],
                ['name' => 'Electrical Cables', 'quantity' => 100, 'unit' => 'meters', 'purchased' => 40, 'unit_price' => 8000],
                ['name' => 'Steel Reinforcement', 'quantity' => 20, 'unit' => 'tons', 'purchased' => 15, 'unit_price' => 450000],
                ['name' => 'Sand & Gravel', 'quantity' => 100, 'unit' => 'tons', 'purchased' => 80, 'unit_price' => 15000],
            ],
            $project2->id => [
                ['name' => 'Cement', 'quantity' => 300, 'unit' => 'bags', 'purchased' => 280, 'unit_price' => 8500],
                ['name' => 'Doors', 'quantity' => 8, 'unit' => 'units', 'purchased' => 6, 'unit_price' => 280000],
                ['name' => 'Tiles', 'quantity' => 800, 'unit' => 'sqm', 'purchased' => 650, 'unit_price' => 7500],
                ['name' => 'Roofing Materials', 'quantity' => 100, 'unit' => '%', 'purchased' => 100, 'unit_price' => 80000],
                ['name' => 'Paint', 'quantity' => 20, 'unit' => 'liters', 'purchased' => 5, 'unit_price' => 5000],
                ['name' => 'Plumbing Materials', 'quantity' => 30, 'unit' => 'sets', 'purchased' => 25, 'unit_price' => 20000],
                ['name' => 'Electrical Fittings', 'quantity' => 50, 'unit' => 'units', 'purchased' => 40, 'unit_price' => 15000],
            ],
            $project3->id => [
                ['name' => 'Cement', 'quantity' => 2000, 'unit' => 'bags', 'purchased' => 0, 'unit_price' => 8500],
                ['name' => 'Structural Steel', 'quantity' => 150, 'unit' => 'tons', 'purchased' => 0, 'unit_price' => 500000],
                ['name' => 'Glass Facade', 'quantity' => 500, 'unit' => 'sqm', 'purchased' => 0, 'unit_price' => 25000],
                ['name' => 'Elevator System', 'quantity' => 2, 'unit' => 'units', 'purchased' => 0, 'unit_price' => 15000000],
            ],
        ];

        foreach ($materials as $projectId => $materialList) {
            foreach ($materialList as $material) {
                ProjectMaterial::create([
                    'project_id' => $projectId,
                    'name' => $material['name'],
                    'quantity' => $material['quantity'],
                    'unit' => $material['unit'],
                    'purchased' => $material['purchased'],
                    'unit_price' => $material['unit_price'],
                    'status' => $material['purchased'] > 0 ? 'in_progress' : 'pending',
                ]);
            }
        }
        $this->command->info('✅ Created materials for all projects');

        // ============================================
        // Create timeline events for each project
        // ============================================

        $timelineEvents = [
            $project1->id => [
                ['event' => 'Project Initiated', 'description' => 'Project kickoff meeting with all stakeholders. Design phase started.'],
                ['event' => 'Design Phase Completed', 'description' => 'Architectural and structural designs finalized and approved.'],
                ['event' => 'Site Preparation', 'description' => 'Site cleared and prepared for foundation work.'],
                ['event' => 'Foundation Laid', 'description' => 'Foundation work completed successfully. Soil test passed.'],
                ['event' => 'Structure Erected', 'description' => 'Structural framework completed. All load-bearing elements in place.'],
                ['event' => 'Roofing Installation Started', 'description' => 'Roofing materials delivered and installation commenced.'],
                ['event' => 'Electrical & Plumbing Rough-in', 'description' => 'Electrical wiring and plumbing rough-in in progress.'],
            ],
            $project2->id => [
                ['event' => 'Project Initiated', 'description' => 'Project kickoff with architect and contractor.'],
                ['event' => 'Design Phase', 'description' => 'Architectural designs finalized and approved.'],
                ['event' => 'Foundation Work', 'description' => 'Foundation and slab work completed.'],
                ['event' => 'Structure Completed', 'description' => 'Structural work completed. Building shell ready.'],
                ['event' => 'Roofing Installed', 'description' => 'Roofing installation completed. Building watertight.'],
                ['event' => 'Finishing Phase Started', 'description' => 'Interior finishing, tiling, and painting commenced.'],
            ],
            $project3->id => [
                ['event' => 'Project Concept', 'description' => 'Project concept and feasibility study initiated.'],
                ['event' => 'Design Phase', 'description' => 'Architectural design in progress. 3D renderings being developed.'],
                ['event' => 'Approvals', 'description' => 'Building permit application in progress.'],
                ['event' => 'Pre-Construction', 'description' => 'Site survey completed. Soil testing conducted.'],
            ],
        ];

        foreach ($timelineEvents as $projectId => $events) {
            foreach ($events as $index => $event) {
                ProjectTimeline::create([
                    'project_id' => $projectId,
                    'user_id' => $user->id,
                    'event' => $event['event'],
                    'description' => $event['description'],
                    'created_at' => now()->subDays(count($events) - $index)->subHours(rand(1, 24)),
                ]);
            }
        }
        $this->command->info('✅ Created timeline events for all projects');

        // ============================================
        // Create tasks for each project
        // ============================================

        $taskLists = [
            $project1->id => [
                ['title' => 'Order remaining doors from Prime Axis', 'priority' => 'high', 'status' => 'pending'],
                ['title' => 'Approve roofing quotation', 'priority' => 'high', 'status' => 'in_progress'],
                ['title' => 'Schedule site inspection', 'priority' => 'medium', 'status' => 'pending'],
                ['title' => 'Upload latest site photos', 'priority' => 'low', 'status' => 'pending'],
                ['title' => 'Review tile samples', 'priority' => 'medium', 'status' => 'pending'],
                ['title' => 'Finalize electrical wiring plan', 'priority' => 'high', 'status' => 'in_progress'],
                ['title' => 'Site meeting with contractor', 'priority' => 'medium', 'status' => 'pending'],
            ],
            $project2->id => [
                ['title' => 'Complete tile installation', 'priority' => 'high', 'status' => 'in_progress'],
                ['title' => 'Finalize interior painting', 'priority' => 'high', 'status' => 'pending'],
                ['title' => 'Install light fixtures', 'priority' => 'medium', 'status' => 'pending'],
                ['title' => 'Landscaping', 'priority' => 'low', 'status' => 'pending'],
                ['title' => 'Kitchen installation', 'priority' => 'high', 'status' => 'pending'],
                ['title' => 'Final inspection', 'priority' => 'medium', 'status' => 'pending'],
            ],
            $project3->id => [
                ['title' => 'Complete architectural designs', 'priority' => 'high', 'status' => 'in_progress'],
                ['title' => 'Obtain building permit', 'priority' => 'high', 'status' => 'pending'],
                ['title' => 'Finalize structural calculations', 'priority' => 'medium', 'status' => 'pending'],
                ['title' => 'Secure construction financing', 'priority' => 'high', 'status' => 'pending'],
                ['title' => 'Develop detailed BOQ', 'priority' => 'medium', 'status' => 'pending'],
            ],
        ];

        foreach ($taskLists as $projectId => $tasks) {
            foreach ($tasks as $task) {
                Task::create([
                    'project_id' => $projectId,
                    'user_id' => $user->id,
                    'title' => $task['title'],
                    'description' => 'Task: ' . $task['title'],
                    'status' => $task['status'],
                    'priority' => $task['priority'],
                    'due_date' => now()->addDays(rand(5, 30)),
                ]);
            }
        }
        $this->command->info('✅ Created tasks for all projects');

        // ============================================
        // Create quotes for each project
        // ============================================

        $quoteData = [
            $project1->id => [
                ['supplier' => 'Prime Axis International Ltd.', 'product' => 'Security Doors', 'amount' => 380000, 'status' => 'received'],
                ['supplier' => 'ABC Roofing Solutions', 'product' => 'Roofing Materials', 'amount' => 2800000, 'status' => 'received'],
                ['supplier' => 'XYZ Tiles & Marble', 'product' => 'Marble Tiles', 'amount' => 850000, 'status' => 'pending'],
                ['supplier' => 'Dangote Cement Plc', 'product' => 'Cement', 'amount' => 425000, 'status' => 'accepted'],
                ['supplier' => 'Smart Lock Hub', 'product' => 'Smart Locks', 'amount' => 250000, 'status' => 'pending'],
            ],
            $project2->id => [
                ['supplier' => 'ABC Roofing Solutions', 'product' => 'Roofing', 'amount' => 800000, 'status' => 'accepted'],
                ['supplier' => 'Premium Marble Nigeria', 'product' => 'Marble Tiles', 'amount' => 750000, 'status' => 'received'],
                ['supplier' => 'BUA Cement Plc', 'product' => 'Cement', 'amount' => 255000, 'status' => 'accepted'],
                ['supplier' => 'Lagos Paints Ltd', 'product' => 'Paint', 'amount' => 150000, 'status' => 'pending'],
            ],
        ];

        foreach ($quoteData as $projectId => $quotes) {
            foreach ($quotes as $quote) {
                Quote::create([
                    'project_id' => $projectId,
                    'user_id' => $user->id,
                    'supplier_id' => $user->id,
                    'product_name' => $quote['product'],
                    'quantity' => rand(1, 20),
                    'unit' => 'units',
                    'unit_price' => $quote['amount'] / rand(1, 5),
                    'amount' => $quote['amount'],
                    'delivery_time' => rand(2, 7) . ' days',
                    'warranty' => rand(1, 3) . ' years',
                    'valid_until' => now()->addDays(rand(7, 20)),
                    'status' => $quote['status'],
                    'notes' => 'Quote for ' . $quote['product'] . ' from ' . $quote['supplier'],
                ]);
            }
        }
        $this->command->info('✅ Created quotes for all projects');

        $this->command->info('🎉 ALL DONE!');
        $this->command->info('📊 Projects created for Eze Celestine:');
        $this->command->info('   - 4-Bedroom Duplex - Guzape (Ongoing)');
        $this->command->info('   - 3-Bedroom Bungalow - Lekki (Ongoing)');
        $this->command->info('   - Commercial Plaza - Marina (Planning)');
        $this->command->info('🔑 Login: ceze46321+3@gmail.com');
        $this->command->info('🔒 Password: password123');
    }
}