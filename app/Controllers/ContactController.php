<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ContactRepositoryInterface;
use Core\Http\Request;
use Core\Http\Response;
use Core\Validation\Validator;
use Core\View\Engine;

class ContactController
{
    private ContactRepositoryInterface $contacts;
    private Engine $view;
    private Validator $validator;

    public function __construct(
        ContactRepositoryInterface $contacts,
        Engine $view,
        Validator $validator
    ) {
        $this->contacts  = $contacts;
        $this->view      = $view;
        $this->validator = $validator;
    }

    

    public function index(Request $request): Response
    {
        $rawQuery = $request->input('q', '');
        $query    = trim((string) $rawQuery);

        if ($query === '') {
            $contacts = $this->contacts->all();
        } else {
            $contacts = $this->contacts->search($query);
        }

        $html = $this->view->render('contacts.index', [
            'contacts' => $contacts,
            'q'        => $query,
        ]);

        return Response::html($html);
    }

    

    public function create(): Response
    {
        $html = $this->view->render('contacts.create', [
            'old'    => [],
            'errors' => [],
        ]);
        return Response::html($html);
    }

    public function store(Request $request): Response
    {
        $data = $this->extractFormFields($request);

        $rules = [
            'name'  => 'required|min:2|max:120',
            'email' => 'email|max:160',
        ];

        $passes = $this->validator->validate($data, $rules);

        if (!$passes) {
            $html = $this->view->render('contacts.create', [
                'old'    => $data,
                'errors' => $this->validator->errors(),
            ]);
            return Response::html($html, 422);
        }

        $now = date('Y-m-d H:i:s');

        $insertData = $data;
        $insertData['created_at'] = $now;
        $insertData['updated_at'] = $now;

        $this->contacts->create($insertData);

        return Response::redirect('/contacts');
    }

    

    public function show(string $id): Response
    {
        $contact = $this->contacts->find((int) $id);

        if ($contact === null) {
            return $this->notFound();
        }

        $html = $this->view->render('contacts.show', [
            'contact' => $contact,
        ]);
        return Response::html($html);
    }

    

    public function edit(string $id): Response
    {
        $contact = $this->contacts->find((int) $id);

        if ($contact === null) {
            return $this->notFound();
        }

        $html = $this->view->render('contacts.edit', [
            'contact' => $contact,
            'old'     => $contact,
            'errors'  => [],
        ]);
        return Response::html($html);
    }

    public function update(Request $request, string $id): Response
    {
        $contact = $this->contacts->find((int) $id);

        if ($contact === null) {
            return $this->notFound();
        }

        $data  = $this->extractFormFields($request);
        $rules = [
            'name'  => 'required|min:2|max:120',
            'email' => 'email|max:160',
        ];

        $passes = $this->validator->validate($data, $rules);

        if (!$passes) {
            $html = $this->view->render('contacts.edit', [
                'contact' => $contact,
                'old'     => $data,
                'errors'  => $this->validator->errors(),
            ]);
            return Response::html($html, 422);
        }

        $updateData = $data;
        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $this->contacts->update((int) $id, $updateData);

        return Response::redirect('/contacts/' . $id);
    }

    

    public function destroy(string $id): Response
    {
        $this->contacts->delete((int) $id);
        return Response::redirect('/contacts');
    }

    

    

    private function extractFormFields(Request $request): array
    {
        $rawName    = (string) $request->input('name',    '');
        $rawEmail   = (string) $request->input('email',   '');
        $rawPhone   = (string) $request->input('phone',   '');
        $rawCompany = (string) $request->input('company', '');
        $rawNotes   = (string) $request->input('notes',   '');

        return [
            'name'    => trim($rawName),
            'email'   => trim($rawEmail)   !== '' ? trim($rawEmail)   : null,
            'phone'   => trim($rawPhone)   !== '' ? trim($rawPhone)   : null,
            'company' => trim($rawCompany) !== '' ? trim($rawCompany) : null,
            'notes'   => trim($rawNotes)   !== '' ? trim($rawNotes)   : null,
        ];
    }

    private function notFound(): Response
    {
        return Response::html('<h1>404 Not Found</h1>', 404);
    }
}
