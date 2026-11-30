<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateStaffUser extends Command
{
    protected $signature = 'staff:create';

    protected $description = 'Create a staff account';

    public function handle(): int
    {
        $data = [
            'username' => trim((string) $this->ask('Username', 'admin')),
            'full_name' => trim((string) $this->ask('Full name')),
            'password' => $this->secret('Password (12–72 characters)'),
            'password_confirmation' => $this->secret('Confirm password'),
        ];

        $validator = Validator::make($data, [
            'username' => [
                'required',
                'string',
                'alpha_dash:ascii',
                'max:50',
                'unique:users,username',
            ],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        User::create(
            $validator->safe()->only([
                'username',
                'full_name',
                'password',
            ])
        );

        $this->info('Staff account created successfully.');

        return self::SUCCESS;
    }
}