<?php

use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Mailjet\Transport\MailjetApiTransport;

beforeEach(function () {
    config([
        'services.mailjet.key' => 'test-key',
        'services.mailjet.secret' => 'test-secret',
    ]);
});

test('mailjet mailer resolves the mailjet api transport', function () {
    config(['services.mailjet.sandbox' => false]);

    $transport = Mail::mailer('mailjet')->getSymfonyTransport();

    expect($transport)->toBeInstanceOf(MailjetApiTransport::class)
        ->and((string) $transport)->not->toContain('sandbox=true');
});

test('mailjet mailer enables sandbox mode when configured', function () {
    config(['services.mailjet.sandbox' => true]);

    $transport = Mail::mailer('mailjet')->getSymfonyTransport();

    expect((string) $transport)->toContain('sandbox=true');
});
