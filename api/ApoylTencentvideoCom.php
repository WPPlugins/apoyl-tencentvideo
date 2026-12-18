<?php
/*
 * @link http://www.girltm.com/
 * @since 1.0.0
 * @package APOYL_TENCENTVIDEO
 * @subpackage APOYL_TENCENTVIDEO/api
 * @author 凹凸曼 <3201361925@qq.com>
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
require APOYL_TENCENTVIDEO_DIR.'api/vod-sdk-v5-2.4.4/vendor/autoload.php';
use TencentCloud\Common\Credential;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Profile\HttpProfile;
use TencentCloud\Common\Exception\TencentCloudSDKException;
use TencentCloud\Vod\V20180717\VodClient;
use TencentCloud\Vod\V20180717\Models\ApplyUploadRequest;
use TencentCloud\Vod\V20180717\Models\DescribeTaskDetailRequest;
use TencentCloud\Vod\V20180717\Models\DescribeMediaInfosRequest;
use TencentCloud\Vod\V20180717\Models\CreateVodPlaybackSignatureRequest;

class ApoylTencentvideoCom
{
    private $cache;
    public function __construct($cache)
    {
        $this->cache = $cache;
    }
    public  function createClient(){
        $cred = new Credential(trim($this->cache['accessid']),trim($this->cache['secretkey']));
        $httpProfile = new HttpProfile();
        $httpProfile->setEndpoint("vod.tencentcloudapi.com");
        $clientProfile = new ClientProfile();
        $clientProfile->setHttpProfile($httpProfile);
        $client = new VodClient($cred, "ap-chongqing", $clientProfile);
        return $client;
    }
    public function putObj($srcPath,$attachment_id)
    {
        global $wpdb;
        $client = $this->createClient();



            try {


                $req = new ApplyUploadRequest();

                $params = array(
                    "MediaType" => "mp4"
                );
                $req->fromJsonString(json_encode($params));

                $resp=$client->ApplyUpload($req);


            } catch(TencentCloudSDKException $e) {

                error_log("VOD:" . $e);

            }

    }
        public function getJobId($jobid){
            $client = $this->createClient();
            try {


                $req = new DescribeTaskDetailRequest();
                $params = array(
                    "TaskId" => $jobid
                );
                $req->fromJsonString(json_encode($params));
                $resp = $client->DescribeTaskDetail($req);

            }
            catch(TencentCloudSDKException $error) {

                error_log("VOD:" .$error->getMessage());

            }
            return $resp;
    }

    public function play($mediaId)
    {
        $client = $this->createClient();

        try {
            $req = new DescribeMediaInfosRequest();

            $params = array(
                "FileIds" => array( $mediaId )
            );
            $req->fromJsonString(json_encode($params));

            $resp = $client->DescribeMediaInfos($req);

        }
        catch(TencentCloudSDKException $error) {

            error_log("VOD:" .$error->getMessage());

        }
        return $resp;
    }

    function getDirectoryPath($url) {
        $parsedUrl = parse_url($url);

        if (!isset($parsedUrl['path']) || empty($parsedUrl['path'])) {
            return '/';
        }

        $path = $parsedUrl['path'];

        $path = strtok($path, '?');
        $path = strtok($path, '#');

        $lastSlashPos = strrpos($path, '/');


        if ($lastSlashPos === 0 || $lastSlashPos === false) {
            return '/';
        } else {


            return substr($path, 0, $lastSlashPos + 1);
        }
    }


}
?>