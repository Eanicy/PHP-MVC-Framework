<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ContactController;
use App\Repositories\ContactRepositoryInterface;
use Core\Http\HttpMethod;
use Core\Http\Request;
use Core\Http\Response;
use Core\Validation\Validator;
use Core\View\Engine;

final class ContactRepositoryStub implements ContactRepositoryInterface
{
    public function all(): array
    {
        return [];
    }

    public function find(int|string $id): ?array
    {
        return [
            'id'      => (int) $id,
            'name'    => 'Ada',
            'email'   => 'ada@example.com',
            'phone'   => '+1 202 555 0143',
            'company' => 'Example Co',
            'notes'   => '',
        ];
    }

    public function create(array $data): int|string
    {
        return 1;
    }

    public function update(int|string $id, array $data): bool
    {
        return true;
    }

    public function delete(int|string $id): bool
    {
        return true;
    }

    public function search(string $query): array
    {
        return [];
    }

    public function totals(): array
    {
        return [];
    }
}

function responseValue(Response $response, string $property): mixed
{
    $ref = new ReflectionClass($response);
    $prop = $ref->getProperty($property);
    return $prop->getValue($response);
}

function assertContainsText(string $needle, string $haystack, string $message): void
{
    if (strpos($haystack, $needle) === false) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$controller = new ContactController(
    new ContactRepositoryStub(),
    new Engine(__DIR__ . '/../app/Views', ['app' => ['name' => 'Test App']]),
    new Validator()
);

$request = new Request(
    HttpMethod::POST,
    '/contacts',
    [],
    [
        'name'    => '',
        'email'   => '',
        'phone'   => '',
        'company' => '',
        'notes'   => '',
    ],
    []
);

$response = $controller->store($request);
$status = responseValue($response, 'status');
$body = responseValue($response, 'body');

if ($status !== 422) {
    fwrite(STDERR, "Blank required contact fields should return 422, got $status." . PHP_EOL);
    exit(1);
}

assertContainsText('Name is required.', $body, 'Missing name required validation error.');
assertContainsText('Email is required.', $body, 'Missing email required validation error.');
assertContainsText('Phone is required.', $body, 'Missing phone required validation error.');
assertContainsText('Company is required.', $body, 'Missing company required validation error.');

$request = new Request(
    HttpMethod::PUT,
    '/contacts/7',
    [],
    [
        'name'    => '',
        'email'   => '',
        'phone'   => '',
        'company' => '',
        'notes'   => '',
    ],
    []
);

$response = $controller->update($request, '7');
$status = responseValue($response, 'status');
$body = responseValue($response, 'body');

if ($status !== 422) {
    fwrite(STDERR, "Blank required contact fields on update should return 422, got $status." . PHP_EOL);
    exit(1);
}

assertContainsText('Name is required.', $body, 'Missing update name required validation error.');
assertContainsText('Email is required.', $body, 'Missing update email required validation error.');
assertContainsText('Phone is required.', $body, 'Missing update phone required validation error.');
assertContainsText('Company is required.', $body, 'Missing update company required validation error.');

$request = new Request(
    HttpMethod::POST,
    '/contacts',
    [],
    [
        'name'    => 'Ada Lovelace',
        'email'   => 'ada@example.com',
        'phone'   => 'call me later',
        'company' => str_repeat('A', 121),
        'notes'   => '',
    ],
    []
);

$response = $controller->store($request);
$status = responseValue($response, 'status');
$body = responseValue($response, 'body');

if ($status !== 422) {
    fwrite(STDERR, "Invalid phone and company should return 422, got $status." . PHP_EOL);
    exit(1);
}

assertContainsText('Phone must be a valid phone number.', $body, 'Missing phone validation error.');
assertContainsText('Company must be at most 120 characters.', $body, 'Missing company validation error.');

$request = new Request(
    HttpMethod::POST,
    '/contacts',
    [],
    [
        'name'    => 'Ada Lovelace',
        'email'   => 'ada@example.com',
        'phone'   => '+1 202 555 0143',
        'company' => 'A',
        'notes'   => '',
    ],
    []
);

$response = $controller->store($request);
$status = responseValue($response, 'status');
$body = responseValue($response, 'body');

if ($status !== 422) {
    fwrite(STDERR, "Company with fewer than 2 letters should return 422, got $status." . PHP_EOL);
    exit(1);
}

assertContainsText('Company must contain at least 2 letters.', $body, 'Missing company letter validation error.');

echo "Contact controller validation test passed." . PHP_EOL;
