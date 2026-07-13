<?php

namespace App\Services;

class FileService
{
    /**
     * @param array $file = $_FILES
     * @param string $path
     * @param bool $isSeed
     * @return string
     * @throws \Exception
     */
    public function save(array $file, string $path = '', bool $isSeed = false): string
    {
        $dirPath = STORAGE_DIR . (!empty($path) ? "/$path" : '');

        if (!file_exists($dirPath)) {
            mkdir($dirPath, 0777, true);
        }

        $args = [
            $file['temp_name'],
            $dirPath . '/' . $file['name'],
        ];
        $funcName = $isSeed ? 'copy' : 'move_uploaded_file';

        if (!@call_user_func($funcName, ...$args)) {
            $error = error_get_last();
            throw new \Exception("[$funcName][ERROR]: File upload error ($error[type] -> $error[message])");
        }

        return $path . '/' . $file['name']; // products/1/image.png
    }

    public function delete()
    {

    }

    static public function url(string $path): string
    {
        return route("storage/$path");
    }
}
