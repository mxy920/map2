<?php
namespace Back\Controller;
use Think\Controller;
use Vendor\Unlimit;
class SettingJmController extends CommController {
	public function _initialize(){
		parent::_initialize();
	}
	public function index(){
		$lists = M('Setting_jm')->order('id asc')->select();
		 $temp = [];
		 foreach($lists as $k=>$v){
		 	$temp[$v['key']] = $v;
		 }
		 // print_r('<pre />');
		// print_r($temp);
		$this->ret = $temp;
		$this->display();
	}
	public function runAdd(){
		// print_r('<pre />');
		// print_r($_POST);

		$temp = [];
		foreach($_POST as $k=>$v){
			if(strpos($k, 'vip_') !== false){
				$temp['vip'][str_replace('vip_', '', $k)] = $v;
			}else if(strpos($k, 'cpdls_') !== false){
				$temp['cpdls'][str_replace('cpdls_', '', $k)] = $v;
			}else if(strpos($k, 'sqfwzx_') !== false){
				$temp['sqfwzx'][str_replace('sqfwzx_', '', $k)] = $v;
			}else if(strpos($k, 'qxdl_') !== false){
				$temp['qxdl'][str_replace('qxdl_', '', $k)] = $v;
			}else if(strpos($k, 'shijdl_') !== false){
				$temp['shijdl'][str_replace('shijdl_', '', $k)] = $v;
			}else if(strpos($k, 'shengjdl_') !== false){
				$temp['shengjdl'][str_replace('shengjdl_', '', $k)] = $v;
			}else if(strpos($k, 'lc_') !== false){
				$temp['lc'][str_replace('lc_', '', $k)] = $v;
			}else if(strpos($k, 'cj_') !== false){
				$temp['cj'][str_replace('cj_', '', $k)] = $v;
			}
		}

		// print_r($temp);

		foreach($temp as $k=>$v){
			M('Setting_jm')->where(['key'=>$k])->save([
					'xfje_price'=>$v['xfje_price'],
					'xfje_count'=>$v['xfje_count'],
					'zkyh'=>$v['zkyh'],
					'cplr'=>$v['cplr'],
					'pjjl'=>$v['pjjl'],
					'gryjfh'=>$v['gryjfh'],
					'gsyjfh'=>$v['gsyjfh'],
					'qyyj'=>$v['qyyj'],
				]);
		}

		redirect($_SERVER['HTTP_REFERER']);
	}




}