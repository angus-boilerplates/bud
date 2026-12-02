<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use RyanChandler\LaravelCloudflareTurnstile\Rules\Turnstile;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            ...$this->turnstileRules(),
        ], [
            'cf-turnstile-response.required' => __('Please complete the security check.'),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }

    /**
     * Get the Turnstile validation rules, if Turnstile is enabled.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function turnstileRules(): array
    {
        if (! config('services.turnstile.enabled')) {
            return [];
        }

        return [
            'cf-turnstile-response' => ['required', 'string', new Turnstile],
        ];
    }
}
