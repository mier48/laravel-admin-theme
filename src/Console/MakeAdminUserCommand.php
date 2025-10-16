<?php

namespace Mier48\LaravelAdminTheme\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MakeAdminUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin-theme:make-user 
                            {--name= : The name of the user}
                            {--email= : The email of the user}
                            {--password= : The password of the user}
                            {--model= : The User model class (default: App\Models\User)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user for the backoffice';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('╔══════════════════════════════════════╗');
        $this->info('║   Laravel Admin Theme - User Setup  ║');
        $this->info('╚══════════════════════════════════════╝');
        $this->newLine();

        // Get user model
        $modelClass = $this->option('model') ?: 'App\Models\User';
        
        if (!class_exists($modelClass)) {
            $this->error("Model class {$modelClass} not found!");
            return 1;
        }

        // Get user data
        $name = $this->option('name') ?: $this->ask('User name');
        $email = $this->option('email') ?: $this->ask('Email address');
        $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');

        // Validate data
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error("  • {$error}");
            }
            return 1;
        }

        // Confirm creation
        $this->newLine();
        $this->info('User details:');
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $name],
                ['Email', $email],
                ['Password', str_repeat('•', strlen($password))],
            ]
        );

        if (!$this->confirm('Do you want to create this user?', true)) {
            $this->warn('User creation cancelled.');
            return 0;
        }

        try {
            // Create user
            $user = $modelClass::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);

            $this->newLine();
            $this->info('✓ User created successfully!');
            $this->newLine();
            
            $this->info("User ID: {$user->id}");
            $this->info("Name: {$user->name}");
            $this->info("Email: {$user->email}");
            
            $this->newLine();
            $this->comment('You can now login to the admin panel with these credentials.');

            // Check if roles package is installed
            if (method_exists($user, 'assignRole')) {
                $this->newLine();
                if ($this->confirm('Do you want to assign a role to this user?', false)) {
                    $role = $this->ask('Role name', 'admin');
                    try {
                        $user->assignRole($role);
                        $this->info("✓ Role '{$role}' assigned to user.");
                    } catch (\Exception $e) {
                        $this->warn("Could not assign role: {$e->getMessage()}");
                    }
                }
            }

            return 0;

        } catch (\Exception $e) {
            $this->error('Failed to create user:');
            $this->error($e->getMessage());
            return 1;
        }
    }
}
