<?php

namespace EcomPHP\Shopee\Tests\Resources;

use EcomPHP\Shopee\Client;
use EcomPHP\Shopee\Resources\Fbs;
use GuzzleHttp\RequestOptions;
use PHPUnit\Framework\TestCase;

class FbsTest extends TestCase
{
    /**
     * @var \PHPUnit\Framework\MockObject\MockObject|Client
     */
    private $client;

    /**
     * @var Fbs
     */
    private $fbs;

    protected function setUp(): void
    {
        $this->client = $this->createMock(Client::class);
        $this->fbs = new Fbs();
        $this->fbs->useApiClient($this->client);
    }

    public function testGetInboundWarehouseList()
    {
        $params = ['region' => 'MY'];
        $expectedResponse = ['warehouse_list' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'GET',
                'fbs/get_inbound_warehouse_list',
                [
                    RequestOptions::QUERY => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundWarehouseList($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetInboundCreationRules()
    {
        $params = ['warehouse_id' => 123];
        $expectedResponse = ['rules' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'GET',
                'fbs/get_inbound_creation_rules',
                [
                    RequestOptions::QUERY => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundCreationRules($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetInboundCandidateSkuList()
    {
        $params = ['warehouse_id' => 123, 'page_size' => 50];
        $expectedResponse = ['sku_list' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'GET',
                'fbs/get_inbound_candidate_sku_list',
                [
                    RequestOptions::QUERY => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundCandidateSkuList($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetInboundTimeSlotList()
    {
        $params = ['warehouse_id' => 123, 'drop_off_date' => '2026-12-20'];
        $expectedResponse = ['slot_list' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'POST',
                'fbs/get_inbound_time_slot_list',
                [
                    RequestOptions::JSON => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundTimeSlotList($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateInboundRequest()
    {
        $params = ['client_request_id' => 'req_001', 'warehouse_id' => 123];
        $expectedResponse = ['inbound_request_id' => 'ir_001'];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'POST',
                'fbs/create_inbound_request',
                [
                    RequestOptions::JSON => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->createInboundRequest($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetInboundRequestDetail()
    {
        $params = ['inbound_request_id' => 'ir_001'];
        $expectedResponse = ['inbound_request' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'GET',
                'fbs/get_inbound_request_detail',
                [
                    RequestOptions::QUERY => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundRequestDetail($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetInboundRequestList()
    {
        $params = ['page_size' => 20, 'page_no' => 1];
        $expectedResponse = ['inbound_request_list' => []];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'GET',
                'fbs/get_inbound_request_list',
                [
                    RequestOptions::QUERY => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->getInboundRequestList($params);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCancelInboundRequest()
    {
        $params = ['inbound_request_id' => 'ir_001'];
        $expectedResponse = ['success' => true];

        $this->client->expects($this->once())
            ->method('call')
            ->with(
                'POST',
                'fbs/cancel_inbound_request',
                [
                    RequestOptions::JSON => $params,
                ]
            )
            ->willReturn($expectedResponse);

        $result = $this->fbs->cancelInboundRequest($params);

        $this->assertEquals($expectedResponse, $result);
    }
}