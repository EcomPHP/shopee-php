<?php

use EcomPHP\Shopee\Resources\MediaSpace;
use PHPUnit\Framework\TestCase;

class MediaSpaceTest extends TestCase
{
    public function testUploadImageSendsMultipleFilesAndOmitsUnsetOptions()
    {
        $media = $this->getMockBuilder(MediaSpace::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['call'])
            ->getMock();
        $media->expects($this->once())->method('call')->with('POST', 'media_space/upload_image', [
            'multipart' => [
                ['name' => 'image', 'contents' => 'first', 'filename' => 'image.jpg'],
                ['name' => 'image', 'contents' => 'second', 'filename' => 'image.jpg'],
                ['name' => 'scene', 'contents' => 'desc'],
            ],
        ]);

        $media->uploadImage(['first', 'second'], 'desc');
    }
}