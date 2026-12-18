<?php
/*
 * @link http://www.girltm.com
 * @since 1.0.0
 * @package Apoyl_Tencentvideo
 * @subpackage Apoyl_Tencentvideo/public/partials
 * @author 凹凸曼 <3201361925@qq.com>
 *
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ($arr['accessid']&&$arr['secretkey']) {
    $file=apoyl_tencentvideo_file('play');
    if($file){
        include $file;
    }
}
?>