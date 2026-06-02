<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Core\View\Engine;

$view = new Engine(__DIR__ . '/../app/Views', [
    'app' => ['name' => 'Test App'],
]);

$cases = [
    'create contact form' => $view->render('contacts.create', [
        'old'    => [],
        'errors' => [],
    ]),
    'edit contact form' => $view->render('contacts.edit', [
        'contact' => ['id' => 7],
        'old'     => ['name' => '', 'email' => '', 'phone' => '', 'company' => '', 'notes' => ''],
        'errors'  => [],
    ]),
];

$failures = [];

foreach ($cases as $name => $html) {
    if (!preg_match('/<form\b[^>]*\bnovalidate\b/i', $html)) {
        $failures[] = "$name should disable browser validation with novalidate.";
    }

    foreach (['required', 'pattern', 'minlength', 'maxlength', 'type="email"', 'type="tel"'] as $attribute) {
        if (stripos($html, $attribute) !== false) {
            $failures[] = "$name should not include HTML validation attribute $attribute.";
        }
    }
}

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}

echo "Contact form HTML validation test passed." . PHP_EOL;
