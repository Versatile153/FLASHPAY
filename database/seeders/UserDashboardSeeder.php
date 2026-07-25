<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use App\Models\UserActivityLog;
use App\Models\UserProfile;
use App\Models\TimeEntry;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class UserDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Starting dashboard seeding...');
        
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Clear existing data
        if (Schema::hasTable('time_entries')) {
            TimeEntry::truncate();
        }
        
        if (Schema::hasTable('tasks')) {
            Task::truncate();
        }
        
        if (Schema::hasTable('user_activity_logs')) {
            UserActivityLog::truncate();
        }
        
        if (Schema::hasTable('projects')) {
            Project::truncate();
        }
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        // Create or get admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@codebridge.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@codebridge.com',
                'phone' => '+1234567890',
                'department' => 'development',
                'position' => 'System Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
                'employee_id' => 'CB-ADMIN-001',
                'joining_date' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Create manager user
        $manager = User::updateOrCreate(
            ['email' => 'manager@codebridge.com'],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'manager@codebridge.com',
                'phone' => '+1234567891',
                'department' => 'development',
                'position' => 'Development Manager',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'is_active' => true,
                'employee_id' => 'CB-MGR-001',
                'joining_date' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Create staff user (logged in user)
        $staff = User::updateOrCreate(
            ['email' => 'john@codebridge.com'],
            [
                'first_name' => 'John',
                'last_name' => 'Okafor',
                'email' => 'john@codebridge.com',
                'phone' => '+2348123456789',
                'department' => 'marketing',
                'position' => 'Marketing Lead',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'is_active' => true,
                'employee_id' => 'CB-STF-001',
                'joining_date' => now(),
                'email_verified_at' => now(),
            ]
        );
        
        $this->command->info('✓ Users created');
        
        // Create or get department
        $dept = Department::updateOrCreate(
            ['code' => 'MKT'],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
                'description' => 'Marketing Department',
                'is_active' => true,
            ]
        );
        
        $this->command->info('✓ Department created');
        
        // Create user profile
        UserProfile::updateOrCreate(
            ['user_id' => $staff->id],
            [
                'bio' => 'Experienced marketing professional passionate about digital growth.',
                'timezone' => 'Africa/Lagos',
                'skills' => json_encode(['Digital Marketing', 'SEO', 'Content Strategy', 'Social Media']),
                'preferences' => json_encode(['notifications' => true, 'email_alerts' => true]),
            ]
        );
        
        $this->command->info('✓ User profile created');
        
        // Create tasks for the staff user
        $tasks = [
            [
                'title' => 'Design new marketing campaign',
                'description' => 'Create a comprehensive marketing campaign for Q2 focusing on social media engagement and lead generation.',
                'priority' => 'high',
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(5),
                'assignee' => $staff->full_name,
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Update website content',
                'description' => 'Refresh homepage and product pages with new testimonials and case studies.',
                'priority' => 'medium',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(3),
                'assignee' => $staff->full_name,
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Analyze competitor strategies',
                'description' => 'Research and document competitor marketing strategies for Q1 report.',
                'priority' => 'medium',
                'status' => 'completed',
                'due_date' => Carbon::now()->subDays(2),
                'completed_at' => Carbon::now()->subDays(1),
                'assignee' => $staff->full_name,
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Prepare monthly report',
                'description' => 'Compile monthly marketing metrics and prepare presentation for leadership team.',
                'priority' => 'high',
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(2),
                'assignee' => $staff->full_name,
                'created_by' => $staff->id,
            ],
            [
                'title' => 'Team meeting preparation',
                'description' => 'Prepare slides and agenda for weekly marketing sync meeting.',
                'priority' => 'low',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(1),
                'assignee' => $staff->full_name,
                'created_by' => $staff->id,
            ],
        ];
        
        foreach ($tasks as $taskData) {
            Task::updateOrCreate(
                [
                    'title' => $taskData['title'],
                    'assignee' => $taskData['assignee'],
                ],
                $taskData
            );
        }
        
        $this->command->info('✓ ' . count($tasks) . ' tasks created');
        
        // Create projects matching the actual model structure
        $projects = [
            [
                'name' => 'Website Redesign Project',
                'code' => 'WRP-2024-001',
                'description' => 'Complete overhaul of company website with modern design and improved UX.',
                'department_id' => $dept->id,
                'project_manager_id' => $staff->id,
                'status' => 'active',
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(20),
                'budget' => 50000.00,
            ],
            [
                'name' => 'Digital Marketing Campaign',
                'code' => 'DMC-2024-002',
                'description' => 'Multi-channel marketing campaign for product launch.',
                'department_id' => $dept->id,
                'project_manager_id' => $staff->id,
                'status' => 'active',
                'start_date' => Carbon::now()->subDays(15),
                'end_date' => Carbon::now()->addDays(25),
                'budget' => 35000.00,
            ],
            [
                'name' => 'SEO Optimization Project',
                'code' => 'SEO-2024-003',
                'description' => 'Improve website SEO and increase organic traffic.',
                'department_id' => $dept->id,
                'project_manager_id' => $staff->id,
                'status' => 'active',
                'start_date' => Carbon::now()->subDays(45),
                'end_date' => Carbon::now()->addDays(10),
                'budget' => 25000.00,
            ],
        ];
        
        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                [
                    'code' => $projectData['code'],
                ],
                $projectData
            );
        }
        
        $this->command->info('✓ ' . count($projects) . ' projects created');
        
        // Create activity logs
        $activities = [
            ['action' => 'login_success', 'metadata' => json_encode(['ip' => '127.0.0.1', 'device' => 'Desktop'])],
            ['action' => 'task_created', 'metadata' => json_encode(['task' => 'Design new marketing campaign'])],
            ['action' => 'task_completed', 'metadata' => json_encode(['task' => 'Analyze competitor strategies'])],
            ['action' => 'profile_updated', 'metadata' => json_encode(['field' => 'position', 'new_value' => 'Marketing Lead'])],
            ['action' => 'dashboard_viewed', 'metadata' => json_encode(['page' => 'dashboard'])],
            ['action' => 'project_created', 'metadata' => json_encode(['project' => 'Website Redesign Project'])],
        ];
        
        foreach ($activities as $index => $activity) {
            UserActivityLog::updateOrCreate(
                [
                    'user_id' => $staff->id,
                    'action' => $activity['action'],
                    'created_at' => Carbon::now()->subHours($index * 2),
                ],
                [
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'metadata' => $activity['metadata'],
                ]
            );
        }
        
        $this->command->info('✓ ' . count($activities) . ' activity logs created');
        
        // Display success message
        $this->command->info('=========================================');
        $this->command->info('✅ Dashboard seeded successfully!');
        $this->command->info('=========================================');
        $this->command->info('');
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('   Email: john@codebridge.com');
        $this->command->info('   Password: password123');
        $this->command->info('');
        $this->command->info('📊 Statistics:');
        $this->command->info('   - Users created: 3');
        $this->command->info('   - Tasks created: ' . count($tasks));
        $this->command->info('   - Projects created: ' . count($projects));
        $this->command->info('   - Activity logs: ' . count($activities));
        $this->command->info('');
        $this->command->info('🏢 Department: Marketing');
        $this->command->info('👤 Project Manager: John Okafor');
        $this->command->info('=========================================');
    }
}