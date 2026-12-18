<?php
/*
 * Plugin Name: apoyl-tencentvideo
 * Plugin URI:  http://www.girltm.com/
 * Description: 实现视频上传到腾讯云云点播，实现文章能播放视频，大量节约服务器带宽流量，腾讯云点播（Video on Demand，VOD）面向音视频、图片等媒体，提供制作上传、存储、转码、媒体处理、媒体 AI、加速分发播放、版权保护等一体化的高品质媒体服务.
 * Version:     1.2.0
 * Author:      凹凸曼
 * Author URI:  http://www.girltm.com/
 * License:     GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: apoyl-tencentvideo
 * Domain Path: /languages
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define('APOYL_TENCENTVIDEO_VERSION','1.2.0');
define('APOYL_TENCENTVIDEO_PREFIX','apoyl_tencentvideo');
define('APOYL_TENCENTVIDEO_PLUGIN_FILE',plugin_basename(__FILE__));
define('APOYL_TENCENTVIDEO_URL',plugin_dir_url( __FILE__ ));
define('APOYL_TENCENTVIDEO_DIR',plugin_dir_path( __FILE__ ));

function apoyl_tencentvideo_activate(){
    require plugin_dir_path(__FILE__).'includes/activator.php';
    Apoyl_Tencentvideo_Activator::activate();
    Apoyl_Tencentvideo_Activator::install_db();
}
register_activation_hook(__FILE__, 'apoyl_tencentvideo_activate');

function apoyl_tencentvideo_deactivate(){
    require plugin_dir_path(__FILE__).'includes/deactivator.php';
    Apoyl_Tencentvideo_Deactivator::deactivate();
}
register_deactivation_hook(__FILE__, 'apoyl_tencentvideo_deactivate');

function apoyl_tencentvideo_uninstall(){
    require plugin_dir_path(__FILE__).'includes/uninstall.php';
    Apoyl_Tencentvideo_Uninstall::uninstall();
}

register_uninstall_hook(__FILE__,'apoyl_tencentvideo_uninstall');

require plugin_dir_path(__FILE__).'includes/tencentvideo.php';

function apoyl_tencentvideo_run(){
    $plugin=new APOYL_TENCENTVIDEO();
    $plugin->run();
}
function apoyl_tencentvideo_file($filename)
{
    $file = WP_PLUGIN_DIR . '/apoyl-common/v1/apoyl-tencentvideo/components/' . $filename . '.php';
    if (file_exists($file))
        return $file;
    return '';
}
require plugin_dir_path(__FILE__).'cron/cron_media.php';
apoyl_tencentvideo_run();
?>