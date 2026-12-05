<?php

use EcomPHP\Shopee\Resources\Media;
use PHPUnit\Framework\TestCase;

class MediaTest extends TestCase
{
    public function testVideoUploadRequestsUseMediaRoutes()
    {
        $requests = [
            ['initVideoUpload', ['hash', 123], 'POST', 'init_video_upload', [
                'json' => ['file_md5' => 'hash', 'file_size' => 123],
            ]],
            ['uploadVideoPart', ['id', 1, 'hash', 'bytes'], 'POST', 'upload_video_part', [
                'multipart' => [
                    ['name' => 'video_upload_id', 'contents' => 'id'],
                    ['name' => 'part_seq', 'contents' => '1'],
                    ['name' => 'content_md5', 'contents' => 'hash'],
                    ['name' => 'part_content', 'contents' => 'bytes', 'filename' => 'part.bin'],
                ],
            ]],
            ['completeVideoUpload', ['id', [1]], 'POST', 'complete_video_upload', [
                'json' => ['video_upload_id' => 'id', 'part_seq_list' => [1]],
            ]],
            ['getVideoUploadResult', ['id'], 'GET', 'get_video_upload_result', [
                'query' => ['video_upload_id' => 'id'],
            ]],
            ['cancelVideoUpload', ['id'], 'POST', 'cancel_video_upload', [
                'json' => ['video_upload_id' => 'id'],
            ]],
        ];

        foreach ($requests as [$method, $arguments, $verb, $route, $options]) {
            $media = $this->getMockBuilder(Media::class)
                ->disableOriginalConstructor()
                ->onlyMethods(['call'])
                ->getMock();
            $media->expects($this->once())->method('call')->with($verb, 'media/'.$route, $options);
            $media->$method(...$arguments);
        }
    }
}