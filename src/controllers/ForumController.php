<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ForumModel;

class ForumController extends Controller
{
    public function index(): void
    {
        $forumModel = new ForumModel();
        $this->render('forum/index', [
            'title' => 'Forum communautaire',
            'subjects' => $forumModel->getSubjects(),
            'categories' => $forumModel->getCategories(),
        ], 'default');
    }

    public function show(string $id): void
    {
        $forumModel = new ForumModel();
        $subject = $forumModel->getSubjectById((int)$id);

        if (!$subject) {
            $this->abort(404, 'Sujet introuvable.');
            return;
        }

        $this->render('forum/show', [
            'title' => $subject['title'],
            'subject' => $subject,
            'responses' => $forumModel->getResponses((int)$id),
        ], 'default');
    }

    public function newSubject(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $this->render('forum/form', [
            'title' => 'Nouveau sujet',
            'error' => null,
            'subject' => null,
        ], 'default');
    }

    public function createSubject(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $tags = trim($_POST['tags'] ?? '');

        if ($title === '' || $content === '') {
            $this->render('forum/form', [
                'title' => 'Nouveau sujet',
                'error' => 'Le titre et le contenu sont obligatoires.',
                'subject' => ['title' => $title, 'content' => $content, 'tags' => $tags],
            ], 'default');
            return;
        }

        $forumModel = new ForumModel();
        $forumModel->createSubject((int)$_SESSION['user_id'], $title, $content, $tags);
        $this->redirect('/forum');
    }

    public function reply(string $id): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $content = trim($_POST['content'] ?? '');
        if ($content === '') {
            $this->redirect('/forum/' . (int)$id);
            return;
        }

        $forumModel = new ForumModel();
        $forumModel->createResponse((int)$id, (int)$_SESSION['user_id'], $content);
        $this->redirect('/forum/' . (int)$id);
    }
}
