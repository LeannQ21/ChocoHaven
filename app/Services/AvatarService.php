<?php

namespace App\Services;

use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class AvatarService
{
    public function store(UploadedFile $file): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException(
                'The PHP GD extension must be enabled to process avatars.'
            );
        }

        $info = @getimagesize($file->getRealPath());

        if (
            ! $info
            || ! in_array(
                $info[2],
                [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP],
                true
            )
            || min($info[0], $info[1]) < 1
            || max($info[0], $info[1]) > 4096
            || $file->getSize() > 2 * 1024 * 1024
        ) {
            throw ValidationException::withMessages([
                'avatar' => 'Choose a JPG, PNG, or WebP up to 2 MB and 4096 × 4096 pixels.',
            ]);
        }

        $source = @imagecreatefromstring($file->getContent());

        if ($source === false) {
            throw ValidationException::withMessages([
                'avatar' => 'The uploaded image could not be processed.',
            ]);
        }

        $avatar = imagecreatetruecolor(256, 256);

        if ($avatar === false) {
            throw new RuntimeException('Could not prepare the avatar.');
        }

        imagealphablending($avatar, false);
        imagesavealpha($avatar, true);

        $transparent = imagecolorallocatealpha($avatar, 0, 0, 0, 127);
        imagefill($avatar, 0, 0, $transparent);

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);

        imagecopyresampled(
            $avatar,
            $source,
            0,
            0,
            (int) (($width - $side) / 2),
            (int) (($height - $side) / 2),
            256,
            256,
            $side,
            $side
        );

        $temporary = tempnam(sys_get_temp_dir(), 'choco_avatar_');

        if ($temporary === false) {
            throw new RuntimeException('Could not create a temporary image.');
        }

        $filename = Str::uuid().'.png';
        $path = 'avatars/'.$filename;

        try {
            if (! imagepng($avatar, $temporary)) {
                throw new RuntimeException('Could not encode the avatar.');
            }

            $stored = Storage::disk('public')->putFileAs(
                'avatars',
                new File($temporary),
                $filename
            );

            if ($stored === false) {
                throw new RuntimeException('Could not save the avatar.');
            }

            return $stored;
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }
}