<?php

use App\Rules\StrongPassword;
use Illuminate\Support\Facades\Validator;

// Unit tests don't need RefreshDatabase

test('rejects password without uppercase', function () {
    $rule      = new StrongPassword;
    $failed    = false;
    $rule->validate('password', 'lowercase1@', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

test('rejects password without lowercase', function () {
    $rule   = new StrongPassword;
    $failed = false;
    $rule->validate('password', 'UPPERCASE1@', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

test('rejects password without number', function () {
    $rule   = new StrongPassword;
    $failed = false;
    $rule->validate('password', 'NoNumbers@', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

test('rejects password without special char', function () {
    $rule   = new StrongPassword;
    $failed = false;
    $rule->validate('password', 'NoSpecial1', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

test('rejects password shorter than 8 chars', function () {
    $rule   = new StrongPassword;
    $failed = false;
    $rule->validate('password', 'Ab1@', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

test('accepts valid password', function () {
    $rule   = new StrongPassword;
    $failed = false;
    $rule->validate('password', 'ValidPass@1', function () use (&$failed) {
        $failed = true;
    });
    expect($failed)->toBeFalse();
});
