<?php
/*
 * @link       http://www.girltm.com/
 * @since      1.0.0
 * @package    APOYL_TENCENTVIDEO
 * @subpackage APOYL_TENCENTVIDEO/includes
 * @author     凹凸曼 <3201361925@qq.com>
 *
 */
class Apoyl_Tencentvideo_i18n {


	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'apoyl-tencentvideo',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
