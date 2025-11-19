<?php
namespace Src\Services;

use Src\Repositories\AutorRepository;
use Src\Repositories\LivroRepository;

class AutorService {
    private AutorRepository $repo;
    private LivroRepository $livroRepo;

    public function __construct(AutorRepository $repo, LivroRepository $livroRepo) {
        $this->repo = $repo;
        $this->livroRepo = $livroRepo;
    }

    public function canDelete(int $id): bool {
        // regra: não pode excluir autor que possua livros
        $count = $this->livroRepo->countByAutor($id);
        return $count === 0;
    }
}