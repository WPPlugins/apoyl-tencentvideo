<?php
/*
 * @link       http://www.girltm.com/
 * @since      1.0.0
 * @package    APOYL_TENCENTVIDEO
 * @subpackage APOYL_TENCENTVIDEO/includes
 * @author     凹凸曼 <3201361925@qq.com>
 *
 */
class Apoyl_Tencentvideo_Deactivator {

	
	public static function deactivate() {
        wp_clear_scheduled_hook('apoyl_tencentvideo_add_cron_interval');
	}

}
