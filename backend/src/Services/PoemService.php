<?php

namespace App\Services;

use App\Models\Poem;
use App\Repositories\PoemRepository;
use Exception;

class PoemService
{
    private PoemRepository $poemRepository;

    public function __construct(PoemRepository $poemRepository)
    {
        $this->poemRepository = $poemRepository;
    }

    public function createPoem(array $data, int $userId): Poem
    {
        if (empty($data['title']) || empty($data['description'])) {
            throw new Exception("Título e descrição são obrigatórios.");
        }

        $poem = new Poem(
            $userId,
            $data['title'],
            $data['description']
        );

        return $this->poemRepository->create($poem);
    }

    public function updatePoem(int $id, array $data, int $userId): bool
    {
        $poem = $this->poemRepository->findById($id);

        if (!$poem) {
            throw new Exception("Poesia não encontrada.");
        }

        if ($poem->userId !== $userId) {
            throw new Exception("Você não tem permissão para editar esta poesia");
        }

        $poem->title = $data['title'] ?? $poem->title;
        $poem->description = $data['description'] ?? $poem->description;

        return $this->poemRepository->update($poem);
    }

    public function deletePoem(int $id, int $userId): bool
    {
        $poem = $this->poemRepository->findById($id);

        if (!$poem) {
            throw new Exception("Poesia não encontrada.");
        }

        if ($poem->userId !== $userId) {
            throw new Exception("Você não tem permissão para excluir esta poesia");
        }

        return $this->poemRepository->delete($id);
    }

    public function getAllPoems(): array
    {
        return $this->poemRepository->findAll();
    }

    public function getUserPoems(int $userId): array
    {
        return $this->poemRepository->findAllByUserId($userId);
    }
}
