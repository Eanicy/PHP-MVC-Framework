<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Core\View\Engine;

$view = new Engine(__DIR__ . '/../app/Views', [
    'app' => ['name' => 'Test App'],
]);

$contact = [
    'id'         => 7,
    'name'       => 'Ada Lovelace',
    'email'      => 'ada@example.com',
    'phone'      => '+1 202 555 0143',
    'company'    => 'Example Co',
    'notes'      => '',
    'created_at' => '2026-06-02 10:00:00',
    'updated_at' => '2026-06-02 10:00:00',
];

$indexHtml = $view->render('contacts.index', [
    'contacts' => [$contact],
    'q'        => '',
]);

$editHtml = $view->render('contacts.edit', [
    'contact' => $contact,
    'old'     => $contact,
    'errors'  => [],
]);

$showHtml = $view->render('contacts.show', [
    'contact' => $contact,
]);

$failures = [];

if (strpos($indexHtml, 'name="_method" value="DELETE"') === false) {
    $failures[] = 'Contacts list should include a delete form for each contact.';
}

if (strpos($indexHtml, 'Delete') === false) {
    $failures[] = 'Contacts list should show a Delete button.';
}

if (strpos($editHtml, 'Delete') !== false || strpos($editHtml, 'name="_method" value="DELETE"') !== false) {
    $failures[] = 'Edit page should not show delete controls.';
}

if (strpos($showHtml, 'Delete') !== false || strpos($showHtml, 'name="_method" value="DELETE"') !== false) {
    $failures[] = 'Contact detail page should not show delete controls.';
}

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}

echo "Contact delete placement test passed." . PHP_EOL;
