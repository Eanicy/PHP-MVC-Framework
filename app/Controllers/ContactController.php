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
    // Repository used for all contact reads/writes; bound to App\Models\Contact in config/bindings.php.
    private ContactRepositoryInterface $contacts;
    // Renderer used to turn contact templates into HTML.
    private Engine $view;
    // Validator used by store() and update() before writing form data.
    private Validator $validator;

    public function __construct(
        ContactRepositoryInterface $contacts,
        Engine $view,
        Validator $validator
    ) {
        // Store the repository resolved by the container.
        $this->contacts  = $contacts;
        // Store the view engine resolved by the container.
        $this->view      = $view;
        // Store the validator resolved by the container.
        $this->validator = $validator;
    }

    // Handles GET /contacts and optional ?q= search requests.
    public function index(Request $request): Response
    {
        // Read the search query from the URL query string via Request::input().
        $rawQuery = $request->input('q', '');
        // Normalize it to a trimmed string before deciding whether to search.
        $query    = trim((string) $rawQuery);

        // With no query, list all contacts.
        if ($query === '') {
            $contacts = $this->contacts->all();
        } else {
            // With a query, search name/email/phone/company through Contact::search().
            $contacts = $this->contacts->search($query);
        }

        // Render app/Views/contacts/index.php with contacts and the current search term.
        $html = $this->view->render('contacts.index', [
            'contacts' => $contacts,
            'q'        => $query,
        ]);

        // Return the rendered list as an HTML response.
        return Response::html($html);
    }

    // Handles GET /contacts/create and shows an empty creation form.
    public function create(): Response
    {
        // Render the create form with no old values and no validation errors.
        $html = $this->view->render('contacts.create', [
            'old'    => [],
            'errors' => [],
        ]);
        // Return the form to the browser.
        return Response::html($html);
    }

    // Handles POST /contacts when the create form is submitted.
    public function store(Request $request): Response
    {
        // Pull form fields from the request and normalize empty optional fields to null.
        $data = $this->extractFormFields($request);

        // Define validation rules before inserting a new contact.
        $rules = [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'required|phone|max:40',
            'company' => 'required|letters_min:2|max:120',
        ];

        // Validate the normalized form data.
        $passes = $this->validator->validate($data, $rules);

        // If validation fails, redisplay the create form with old values and error messages.
        if (!$passes) {
            $html = $this->view->render('contacts.create', [
                'old'    => $data,
                'errors' => $this->validator->errors(),
            ]);
            // 422 tells the browser/client the form submission was syntactically valid but semantically invalid.
            return Response::html($html, 422);
        }

        // Timestamp the new row before inserting it.
        $now = date('Y-m-d H:i:s');

        // Start the insert payload with the validated form fields.
        $insertData = $data;
        // Set the creation timestamp expected by the schema.
        $insertData['created_at'] = $now;
        // Set the initial update timestamp to the same value.
        $insertData['updated_at'] = $now;

        // Insert the contact through the repository/model; this calls Model::create().
        $this->contacts->create($insertData);

        // Redirect to the index so a refresh does not resubmit the form.
        return Response::redirect('/contacts');
    }

    // Handles GET /contacts/{id}; Dispatcher passes {id} from the route into this parameter.
    public function show(string $id): Response
    {
        // Look up the contact by primary key through Model::find().
        $contact = $this->contacts->find((int) $id);

        // Return a 404 response when the id does not exist.
        if ($contact === null) {
            return $this->notFound();
        }

        // Render app/Views/contacts/show.php with the found contact.
        $html = $this->view->render('contacts.show', [
            'contact' => $contact,
        ]);
        // Return the rendered details page.
        return Response::html($html);
    }

    // Handles GET /contacts/{id}/edit; Dispatcher supplies the route id.
    public function edit(string $id): Response
    {
        // Load the existing contact so the edit form can be pre-filled.
        $contact = $this->contacts->find((int) $id);

        // Return a 404 when the contact does not exist.
        if ($contact === null) {
            return $this->notFound();
        }

        // Render the edit form with the contact as both record context and old form values.
        $html = $this->view->render('contacts.edit', [
            'contact' => $contact,
            'old'     => $contact,
            'errors'  => [],
        ]);
        // Return the edit form to the browser.
        return Response::html($html);
    }

    // Handles PUT /contacts/{id}; HTML reaches this through a POST form with _method=PUT.
    public function update(Request $request, string $id): Response
    {
        // Load the contact first so missing ids do not create accidental updates.
        $contact = $this->contacts->find((int) $id);

        // Return a 404 when there is nothing to update.
        if ($contact === null) {
            return $this->notFound();
        }

        // Normalize incoming form data for validation and persistence.
        $data  = $this->extractFormFields($request);
        // Use the same field rules as creation.
        $rules = [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'required|phone|max:40',
            'company' => 'required|letters_min:2|max:120',
        ];

        // Validate the update payload.
        $passes = $this->validator->validate($data, $rules);

        // If validation fails, redisplay the edit form with submitted values and messages.
        if (!$passes) {
            $html = $this->view->render('contacts.edit', [
                'contact' => $contact,
                'old'     => $data,
                'errors'  => $this->validator->errors(),
            ]);
            // Return 422 to mark the failed form validation.
            return Response::html($html, 422);
        }

        // Start the update payload with validated form fields.
        $updateData = $data;
        // Only updated_at changes on edit; created_at stays untouched.
        $updateData['updated_at'] = date('Y-m-d H:i:s');

        // Persist the changes through Model::update().
        $this->contacts->update((int) $id, $updateData);

        // Redirect back to the contact detail page after saving.
        return Response::redirect('/contacts/' . $id);
    }

    // Handles DELETE /contacts/{id}; index.php delete forms call this with _method=DELETE.
    public function destroy(string $id): Response
    {
        // Delete by primary key through Model::delete(); missing ids simply affect zero rows.
        $this->contacts->delete((int) $id);
        // Redirect to the list after deletion.
        return Response::redirect('/contacts');
    }

    // Shared form normalizer called by store() and update().
    private function extractFormFields(Request $request): array
    {
        // Read each submitted field from POST data, falling back to an empty string.
        $rawName    = (string) $request->input('name',    '');
        $rawEmail   = (string) $request->input('email',   '');
        $rawPhone   = (string) $request->input('phone',   '');
        $rawCompany = (string) $request->input('company', '');
        $rawNotes   = (string) $request->input('notes',   '');

        // Return trimmed values; optional fields become null so the database stores clean empty values.
        return [
            'name'    => trim($rawName),
            'email'   => trim($rawEmail)   !== '' ? trim($rawEmail)   : null,
            'phone'   => trim($rawPhone)   !== '' ? trim($rawPhone)   : null,
            'company' => trim($rawCompany) !== '' ? trim($rawCompany) : null,
            'notes'   => trim($rawNotes)   !== '' ? trim($rawNotes)   : null,
        ];
    }

    // Small helper used by show() and edit()/update() when an id cannot be found.
    private function notFound(): Response
    {
        // Return a plain 404 HTML response.
        return Response::html('<h1>404 Not Found</h1>', 404);
    }
}
