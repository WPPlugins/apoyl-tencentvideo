<?php
/*
 * @link       http://www.girltm.com/
 * @since      1.0.0
 * @package    APOYL_TENCENTVIDEO
 * @subpackage APOYL_TENCENTVIDEO/cron
 * @author     凹凸曼 <3201361925@qq.com>
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
add_filter('cron_schedules', 'apoyl_tencentvideo_add_cron_interval');
function apoyl_tencentvideo_add_cron_interval($schedules){
    $schedules['apoyl_tencentvideo_two_minutes']=array(
        'interval'=>120,
        'display'=>esc_html__('Synchronize media two minutes'),

    );
    return $schedules;
}

if(!wp_next_scheduled('apoyl_tencentvideo_add_cron_interval'))
    wp_schedule_event(time(),'apoyl_tencentvideo_two_minutes','apoyl_tencentvideo_add_cron_interval');

function apoyl_tencentvideo_cron_exec(){
    global $wpdb;
    $file = apoyl_tencentvideo_file('cronexec');
    if ($file) {
        include $file;
    }

}

add_action('apoyl_tencentvideo_add_cron_interval', 'apoyl_tencentvideo_cron_exec');
?>