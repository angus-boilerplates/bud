<?php

use Laravel\Fortify\Features;
use RyanChandler\LaravelCloudflareTurnstile\Facades\Turnstile;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk()
        ->assertSee('cf-turnstile', false);
});

test('new users can register', function () {
    Turnstile::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'cf-turnstile-response' => Turnstile::dummy(),
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users cannot register without completing turnstile', function () {
    Turnstile::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('cf-turnstile-response');

    $this->assertGuest();
});

test('users cannot register when turnstile verification fails', function () {
    Turnstile::fake()->fail();

    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'cf-turnstile-response' => Turnstile::dummy(),
    ]);

    $response->assertSessionHasErrors('cf-turnstile-response');

    $this->assertGuest();
});

test('users can register without turnstile when it is disabled', function () {
    config(['services.turnstile.enabled' => false]);

    $this->get(route('register'))
        ->assertOk()
        ->assertDontSee('cf-turnstile', false);

    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});
