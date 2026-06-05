<?php
class CategoryController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $uid = Auth::id();
        $this->render('categories/index', [
            'title'      => 'Catégories',
            'categories' => Category::forUser($uid),
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $uid    = Auth::id();
        $nom    = htmlspecialchars(trim($_POST['nom']    ?? ''));
        $icone  = htmlspecialchars(trim($_POST['icone']  ?? 'fa-tag'));
        $couleur= htmlspecialchars(trim($_POST['couleur']?? '#6366f1'));
        $type   = $_POST['type'] ?? 'both';

        if (!$nom) { $this->flash('error', 'Nom requis.'); $this->redirect('/categories'); }

        Category::create(['nom' => $nom, 'icone' => $icone, 'couleur' => $couleur,
                          'type' => $type, 'created_by' => $uid]);
        $this->flash('success', 'Catégorie créée.');
        $this->redirect('/categories');
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $id     = (int)($_POST['id']      ?? 0);
        $nom    = htmlspecialchars(trim($_POST['nom']    ?? ''));
        $icone  = htmlspecialchars(trim($_POST['icone']  ?? 'fa-tag'));
        $couleur= htmlspecialchars(trim($_POST['couleur']?? '#6366f1'));
        $type   = $_POST['type'] ?? 'both';

        if (!$nom) { $this->flash('error', 'Nom requis.'); $this->redirect('/categories'); }

        Category::update($id, compact('nom','icone','couleur','type'));
        $this->flash('success', 'Catégorie mise à jour.');
        $this->redirect('/categories');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        $id = (int)($_POST['id'] ?? 0);
        $cat = Category::findById($id);
        if (!$cat || $cat['is_default']) {
            $this->flash('error', 'Impossible de supprimer une catégorie par défaut.');
        } else {
            Category::delete($id);
            $this->flash('success', 'Catégorie supprimée.');
        }
        $this->redirect('/categories');
    }
}
