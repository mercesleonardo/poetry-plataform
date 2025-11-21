<?php

namespace App\Services;

use Psr\Http\Message\UploadedFileInterface;
use Exception;

class ImageService
{
    // Diretório onde salvaremos (caminho absoluto dentro do container)
    private string $targetDirectory = __DIR__ . '/../../public/uploads/';

    private array $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    private int $maxSize = 2 * 1024 * 1024; // 2MB

    public function upload(UploadedFileInterface $file): string
    {
        // 1. Verificar erro de upload
        if ($file->getError() !== UPLOAD_ERR_OK) {
            throw new Exception('Erro no envio do arquivo.');
        }

        // 2. Validar Tamanho
        if ($file->getSize() > $this->maxSize) {
            throw new Exception('A imagem deve ter no máximo 2MB.');
        }

        // 3. Validar Tipo (MIME Type)
        $clientMediaType = $file->getClientMediaType();
        if (!in_array($clientMediaType, $this->allowedTypes)) {
            throw new Exception('Formato inválido. Use JPG, PNG ou WebP.');
        }

        // 4. Gerar nome único (para evitar sobrescrever arquivos)
        $extension = pathinfo($file->getClientFilename(), PATHINFO_EXTENSION);
        $basename = bin2hex(random_bytes(8)); // Gera string aleatória
        $filename = sprintf('%s.%0.8s', $basename, $extension);

        // 5. Mover o arquivo
        try {
            $file->moveTo($this->targetDirectory . $filename);
        } catch (Exception $e) {
            throw new Exception('Falha ao salvar a imagem no servidor.');
        }

        // Retorna o caminho relativo para salvar no banco
        return 'uploads/' . $filename;
    }
}
