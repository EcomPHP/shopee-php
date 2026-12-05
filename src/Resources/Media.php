<?php
/*
 * This file is part of shopee-php.
 *
 * Copyright (c) 2024 Jin <j@sax.vn> All rights reserved.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace EcomPHP\Shopee\Resources;

use EcomPHP\Shopee\Resource;
use GuzzleHttp\RequestOptions;

class Media extends Resource
{
    /**
     * API: v2.media.init_video_upload
     */
    public function initVideoUpload($file_md5, $file_size)
    {
        return $this->call('POST', 'media/init_video_upload', [
            RequestOptions::JSON => ['file_md5' => $file_md5, 'file_size' => $file_size],
        ]);
    }

    /**
     * API: v2.media.upload_video_part
     */
    public function uploadVideoPart($video_upload_id, $part_seq, $content_md5, $part_content)
    {
        return $this->call('POST', 'media/upload_video_part', [
            RequestOptions::MULTIPART => [
                ['name' => 'video_upload_id', 'contents' => $video_upload_id],
                ['name' => 'part_seq', 'contents' => (string) $part_seq],
                ['name' => 'content_md5', 'contents' => $content_md5],
                ['name' => 'part_content', 'contents' => $part_content, 'filename' => 'part.bin'],
            ],
        ]);
    }

    /**
     * API: v2.media.complete_video_upload
     */
    public function completeVideoUpload($video_upload_id, $part_seq_list)
    {
        return $this->call('POST', 'media/complete_video_upload', [
            RequestOptions::JSON => ['video_upload_id' => $video_upload_id, 'part_seq_list' => $part_seq_list],
        ]);
    }

    /**
     * API: v2.media.get_video_upload_result
     */
    public function getVideoUploadResult($video_upload_id)
    {
        return $this->call('GET', 'media/get_video_upload_result', [
            RequestOptions::QUERY => ['video_upload_id' => $video_upload_id],
        ]);
    }

    /**
     * API: v2.media.cancel_video_upload
     */
    public function cancelVideoUpload($video_upload_id)
    {
        return $this->call('POST', 'media/cancel_video_upload', [
            RequestOptions::JSON => ['video_upload_id' => $video_upload_id],
        ]);
    }

    /**
     * API: v2.media.upload_image
     */
    public function uploadImage($image)
    {
        $filename = 'image.jpg';
        if ($image instanceof \SplFileInfo) {
            $filename = $image->getFilename();
            $image = file_get_contents($image->getPathname());
        }

        return $this->call('POST', 'media/upload_image', [
            RequestOptions::MULTIPART => [
                ['name' => 'image', 'contents' => $image, 'filename' => $filename],
            ],
        ]);
    }
}