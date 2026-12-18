<?php
/*
 * @link       http://www.girltm.com/
 * @since      1.0.0
 * @package    APOYL_TENCENTVIDEO
 * @subpackage APOYL_TENCENTVIDEO/includes
 * @author     凹凸曼 <3201361925@qq.com>
 *
 */
class Apoyl_Tencentvideo_Uninstall {

	
	public static function uninstall() {
	    global $wpdb;
        delete_option('apoyl-tencentvideo-settings');
	}

}
