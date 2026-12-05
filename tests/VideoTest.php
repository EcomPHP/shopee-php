<?php

use EcomPHP\Shopee\Client;
use PHPUnit\Framework\TestCase;

class VideoTest extends TestCase
{
    public function testVideoRequestsUseTheCorrectPathAndPayload()
    {
        $client = $this->getMockBuilder(Client::class)->disableOriginalConstructor()->onlyMethods(['call'])->getMock();
        $client->expects($this->exactly(3))->method('call')->withConsecutive(
            ['GET', 'video/get_video_list', ['query' => ['page_no' => 1]]],
            ['POST', 'video/post_video', ['json' => ['video_id' => '123']]],
            ['GET', 'video/get_prodcut_performance_list', ['query' => []]]
        );

        $video = $client->Video;
        $video->getVideoList(['page_no' => 1]);
        $video->postVideo(['video_id' => '123']);
        $video->getProductPerformanceList();
    }

    public function testVideoSignatureUsesUserIdentityInsteadOfShopOrPrincipal()
    {
        $client = new Client(123, 'secret');
        $path = '/api/v2/video/get_video_list';
        $query = [
            'timestamp' => 1610000000,
            'access_token' => 'token',
            'user_id' => 456,
            'shop_id' => 789,
            'principal_id' => 987,
        ];

        $client->prepareSignature($path, $query);

        $this->assertSame(hash_hmac('sha256', '123'.$path.'1610000000token456', 'secret'), $query['sign']);
        $this->assertArrayNotHasKey('shop_id', $query);
        $this->assertArrayNotHasKey('principal_id', $query);
    }
}