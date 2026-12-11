<?php
/*
 * This file is part of shopee-php.
 *
 * Copyright (c) 2026 Jin <j@sax.vn> All rights reserved.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace EcomPHP\Shopee\Resources;

use EcomPHP\Shopee\Resource;
use GuzzleHttp\RequestOptions;

class Fbs extends Resource
{
    /**
     * API: v2.fbs.get_inbound_warehouse_list
     * Get available inbound warehouse list.
     */
    public function getInboundWarehouseList($params = [])
    {
        return $this->call('GET', 'fbs/get_inbound_warehouse_list', [
            RequestOptions::QUERY => $params,
        ]);
    }

    /**
     * API: v2.fbs.get_inbound_creation_rules
     * Get inbound creation rules.
     */
    public function getInboundCreationRules($params = [])
    {
        return $this->call('GET', 'fbs/get_inbound_creation_rules', [
            RequestOptions::QUERY => $params,
        ]);
    }

    /**
     * API: v2.fbs.get_inbound_candidate_sku_list
     * Get inbound candidate sku list.
     */
    public function getInboundCandidateSkuList($params = [])
    {
        return $this->call('GET', 'fbs/get_inbound_candidate_sku_list', [
            RequestOptions::QUERY => $params,
        ]);
    }

    /**
     * API: v2.fbs.get_inbound_time_slot_list
     * Get available inbound time slots.
     */
    public function getInboundTimeSlotList($params = [])
    {
        return $this->call('POST', 'fbs/get_inbound_time_slot_list', [
            RequestOptions::JSON => $params,
        ]);
    }

    /**
     * API: v2.fbs.create_inbound_request
     * Create inbound request.
     */
    public function createInboundRequest($params = [])
    {
        return $this->call('POST', 'fbs/create_inbound_request', [
            RequestOptions::JSON => $params,
        ]);
    }

    /**
     * API: v2.fbs.get_inbound_request_detail
     * Get inbound request detail.
     */
    public function getInboundRequestDetail($params = [])
    {
        return $this->call('GET', 'fbs/get_inbound_request_detail', [
            RequestOptions::QUERY => $params,
        ]);
    }

    /**
     * API: v2.fbs.get_inbound_request_list
     * Get inbound request list.
     */
    public function getInboundRequestList($params = [])
    {
        return $this->call('GET', 'fbs/get_inbound_request_list', [
            RequestOptions::QUERY => $params,
        ]);
    }

    /**
     * API: v2.fbs.cancel_inbound_request
     * Cancel inbound request.
     */
    public function cancelInboundRequest($params = [])
    {
        return $this->call('POST', 'fbs/cancel_inbound_request', [
            RequestOptions::JSON => $params,
        ]);
    }
}