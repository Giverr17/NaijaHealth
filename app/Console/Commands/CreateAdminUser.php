<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:create
                            {--name= : Full name of the admin}
                            {--email= : Email address}
                            {--password= : Password (min 8 characters)}';

    /**
     * The console command description.
     */
    protected $description = 'Create a new NaijaHealth administrator account securely';

    public function handle(): int
    {
        $this->info('');
        $this->info('  ╔══════════════════════════════════╗');
        $this->info('  ║   NaijaHealth Admin Creator      ║');
        $this->info('  ╚══════════════════════════════════╝');
        $this->info('');

        // Collect inputs
        $name = $this->option('name') ?: $this->ask('  Full Name');
        $email = $this->option('email') ?: $this->ask('  Email Address');
        $password = $this->option('password') ?: $this->secret('  Password (min 8 chars)');

        // Validate
        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name'     => 'required|string|min:2|max:100',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
            ]
        );

        if ($validator->fails()) {
            $this->newLine();
            $this->error('  Validation failed:');
            foreach ($validator->errors()->all() as $err) {
                $this->line("    • {$err}");
            }
            $this->newLine();
            return self::FAILURE;
        }

        // Confirm before creating
        $this->newLine();
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $name],
                ['Email', $email],
                ['Role', 'admin'],
                ['Password', str_repeat('*', strlen($password))],
            ]
        );

        if (!$this->confirm('  Create this admin account?', true)) {
            $this->warn('  Aborted. No account was created.');
            return self::FAILURE;
        }

        // Create the user
        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'role'     => UserRole::Admin,
        ]);

        $this->newLine();
        $this->info("  ✓ Admin account created successfully!");
        $this->line("    Name:  {$user->name}");
        $this->line("    Email: {$user->email}");
        $this->line("    ID:    {$user->id}");
        $this->newLine();

        return self::SUCCESS;
    }
}
