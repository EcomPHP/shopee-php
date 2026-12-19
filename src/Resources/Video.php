<?php
/*
 * This file is part of shopee-php.
 *
 * (c) Jin <j@sax.vn>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace EcomPHP\Shopee\Resources;

use EcomPHP\Shopee\Resource;
use GuzzleHttp\RequestOptions;

class Video extends Resource
{
    public function getCoverList($params = [])
    {
        return $this->get('get_cover_list', $params);
    }

    public function editVideoInfo($data)
    {
        return $this->post('edit_video_info', $data);
    }

    public function postVideo($data)
    {
        return $this->post('post_video', $data);
    }

    public function getVideoList($params = [])
    {
        return $this->get('get_video_list', $params);
    }

    public function getVideoDetail($params = [])
    {
        return $this->get('get_video_detail', $params);
    }

    public function deleteVideo($data)
    {
        return $this->post('delete_video', $data);
    }

    public function getOverviewPerformance($params = [])
    {
        return $this->get('get_overview_performance', $params);
    }

    public function getMetricTrend($params = [])
    {
        return $this->get('get_metric_trend', $params);
    }

    public function getUserDemographics($params = [])
    {
        return $this->get('get_user_demographics', $params);
    }

    public function getVideoPerformanceList($params = [])
    {
        return $this->get('get_video_performance_list', $params);
    }

    /**
     * API: v2.video.get_prodcut_performance_list
     */
    public function getProductPerformanceList($params = [])
    {
        return $this->get('get_prodcut_performance_list', $params);
    }

    public function getVideoDetailPerformance($params = [])
    {
        return $this->get('get_video_detail_performance', $params);
    }

    public function getVideoDetailMetricTrend($params = [])
    {
        return $this->get('get_video_detail_metric_trend', $params);
    }

    public function getVideoDetailAudienceDistribution($params = [])
    {
        return $this->get('get_video_detail_audience_distribution', $params);
    }

    public function getVideoDetailProductPerformance($params = [])
    {
        return $this->get('get_video_detail_product_performance', $params);
    }

    public function getAffiliatePdpVideoList($params = [])
    {
        return $this->get('get_affiliate_pdp_video_list', $params);
    }

    public function getProductPageVideoEligibility($params = [])
    {
        return $this->get('get_product_page_video_eligibility', $params);
    }

    public function updateProductPageVideoEligibility($data)
    {
        return $this->post('update_product_page_video_eligibility', $data);
    }

    private function get($action, $params)
    {
        return $this->call('GET', 'video/'.$action, [RequestOptions::QUERY => $params]);
    }

    private function post($action, $data)
    {
        return $this->call('POST', 'video/'.$action, [RequestOptions::JSON => $data]);
    }
}