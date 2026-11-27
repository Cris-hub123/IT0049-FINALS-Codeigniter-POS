<?php
namespace App\Libraries;
use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;
class ImageUploads
{
    private function directory(string $folder): string
    {
        if (! in_array($folder, ['products', 'avatars'], true)) throw new RuntimeException('Invalid upload directory.');
        $root = FCPATH . 'uploads';
        if (! is_dir($root) && ! mkdir($root, 0775, true) && ! is_dir($root)) throw new RuntimeException('Upload storage is unavailable.');
        $path = $root . DIRECTORY_SEPARATOR . $folder;
        if (! is_dir($path) && ! mkdir($path, 0775, true) && ! is_dir($path)) throw new RuntimeException('Upload storage is unavailable.');
        $public = realpath(FCPATH); $realRoot = realpath($root); $real = realpath($path);
        if ($public === false || $realRoot === false || $real === false || dirname($realRoot) !== $public || dirname($real) !== $realRoot || is_link($root) || is_link($path)) throw new RuntimeException('Unsafe upload storage path.');
        return $real;
    }
    public function store(UploadedFile $file, string $folder): string
    {
        if (! $file->isValid() || $file->getSize() > 2 * 1024 * 1024) throw new RuntimeException('Choose a valid JPG or PNG image up to 2 MB.');
        $info = @getimagesize($file->getTempName()); $mime = $file->getMimeType();
        if ($info === false || ! in_array($mime, ['image/jpeg', 'image/png'], true) || $info['mime'] !== $mime || $info[0] > 4096 || $info[1] > 4096) throw new RuntimeException('Choose a JPG or PNG image no larger than 4096 by 4096 pixels.');
        $name = bin2hex(random_bytes(16)) . ($mime === 'image/png' ? '.png' : '.jpg');
        $target = $this->directory($folder) . DIRECTORY_SEPARATOR . $name;
        try {
            $size = $folder === 'avatars' ? 300 : 600;
            service('image')->withFile($file->getTempName())->fit($size, $size, 'center')->save($target);
        } catch (\Throwable $e) {
            $this->remove($folder, $name);
            throw new RuntimeException('The image could not be prepared. Please choose another image.');
        }
        return $name;
    }
    public function remove(string $folder, ?string $name): void
    {
        if (! is_string($name) || ! preg_match('/^[a-f0-9]{32}\.(jpg|png)$/D', $name)) return;
        $dir = $this->directory($folder); $path = $dir . DIRECTORY_SEPARATOR . $name; $real = realpath($path);
        if ($real !== false && dirname($real) === $dir && ! is_link($path) && is_file($real)) {
            if (! @unlink($real)) log_message('warning', 'An obsolete processed upload could not be removed.');
        }
    }
    public function url(string $folder, ?string $name): string
    {
        if ($name !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png)$/D', $name)) {
            $path = $this->directory($folder) . DIRECTORY_SEPARATOR . $name;
            if (is_file($path) && ! is_link($path)) return base_url('uploads/' . $folder . '/' . $name);
        }
        return base_url('assets/img/' . ($folder === 'avatars' ? 'avatar' : 'product') . '-placeholder.svg');
    }
}
