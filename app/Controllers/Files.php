<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Files extends BaseController
{
    /**
     * Download lampiran file from writable/uploads/lampiran.
     *
     * @param string $filename
     * @return ResponseInterface
     */
    public function downloadLampiran(string $filename)
    {
        // Sanitize filename to prevent directory traversal
        $filename = basename($filename);
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'lampiran' . DIRECTORY_SEPARATOR . $filename;

        if (! is_file($path)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Berkas tidak ditemukan.',
            ]);
        }

        // Force download with original file name
        return $this->response->download($path, null)->setFileName($filename);
    }
}
