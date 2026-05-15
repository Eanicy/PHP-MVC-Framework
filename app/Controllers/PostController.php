<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\PostRepositoryInterface;
use Core\Http\Request;
use Core\Http\Response;
use Core\Validation\Validator;
use Core\View\Engine;

final class PostController
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
        private readonly Engine $view,
        private readonly Validator $validator,
    ) {}

    public function index(): Response
    {
        return Response::html($this->view->render('posts.index', [
            'posts' => $this->posts->all(),
        ]));
    }

    public function create(): Response
    {
        return Response::html($this->view->render('posts.create', [
            'old' => [],
            'errors' => [],
        ]));
    }

    public function store(Request $request): Response
    {
        $data = [
            'title' => (string) $request->input('title', ''),
            'body'  => (string) $request->input('body', ''),
        ];

        if (!$this->validator->validate($data, [
            'title' => 'required|min:3|max:120',
            'body'  => 'required|min:5',
        ])) {
            return Response::html($this->view->render('posts.create', [
                'old' => $data,
                'errors' => $this->validator->errors(),
            ]), 422);
        }

        $this->posts->create([
            ...$data,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return Response::redirect('/posts');
    }

    public function show(string $id): Response
    {
        $post = $this->posts->find((int) $id);
        if ($post === null) return Response::html('<h1>404 Not Found</h1>', 404);

        return Response::html($this->view->render('posts.show', ['post' => $post]));
    }

    public function edit(string $id): Response
    {
        $post = $this->posts->find((int) $id);
        if ($post === null) return Response::html('<h1>404 Not Found</h1>', 404);

        return Response::html($this->view->render('posts.edit', [
            'post'   => $post,
            'old'    => $post,
            'errors' => [],
        ]));
    }

    public function update(Request $request, string $id): Response
    {
        $post = $this->posts->find((int) $id);
        if ($post === null) return Response::html('<h1>404 Not Found</h1>', 404);

        $data = [
            'title' => (string) $request->input('title', ''),
            'body'  => (string) $request->input('body', ''),
        ];

        if (!$this->validator->validate($data, [
            'title' => 'required|min:3|max:120',
            'body'  => 'required|min:5',
        ])) {
            return Response::html($this->view->render('posts.edit', [
                'post' => $post,
                'old'  => $data,
                'errors' => $this->validator->errors(),
            ]), 422);
        }

        $this->posts->update((int) $id, $data);
        return Response::redirect('/posts/' . $id);
    }

    public function destroy(string $id): Response
    {
        $this->posts->delete((int) $id);
        return Response::redirect('/posts');
    }
}
