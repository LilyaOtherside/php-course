<?php

namespace Tests\Unit\Services;

use App\Exceptions\FileServiceException;
use App\Services\FileService;
use Exception;
use Faker\Factory;
use JetBrains\PhpStorm\NoReturn;
use PHPUnit\Framework\Attributes\Test;
use Smknstd\FakerPicsumImages\FakerPicsumImagesProvider;
use Tests\TestCase;

class FileServiceTest extends TestCase
{
    protected FileService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = container()->make(FileService::class);
    }

    #[NoReturn]
    #[Test]
    public function itUploadsFile(): void
    {
        $faker = Factory::create();
        $faker->addProvider(new FakerPicsumImagesProvider($faker));

        $filePath = $faker->image(dir: '/tmp');

        $file = [
            'name' => 'test_image.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => $filePath,
            'error' => UPLOAD_ERR_OK,
            'size' => filesize($filePath),
        ];

        $result = $this->service->save($file, 'tests', isSeed: true);

        $this->assertSame('tests/test_image.jpg', $result);
        $this->assertFileExists(STORAGE_DIR . '/' . $result);

        $this->service->delete($result);
        unlink($filePath);
    }

    #[NoReturn]
    #[Test]
    public function itThrowsAnExceptionOnTheWrongFile(): void
    {
        $file = [
            'name' => 'test_image.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => 'test',
            'error' => UPLOAD_ERR_OK,
            'size' => 500,
        ];

        $this->expectException(FileServiceException::class);
        $this->expectExceptionMessageIsOrContains('[copy][ERROR]: File upload error (2 -> copy(test): Failed to open stream: No such file or directory)');
        $this->service->save($file, 'tests', isSeed: true);
    }
}
