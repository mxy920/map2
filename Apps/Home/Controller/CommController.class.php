<?php
namespace Home\Controller;
use Think\Controller;
class CommController extends Controller {
	public function _initialize(){
		$setting = M('Setting')->select();
		$temp= array();
		foreach($setting as $k=>$v){
			$temp[$v['field']]	= $v;
		}
		// print_r($temp);
		$this->setting = $temp;

		$cates = M('Cat')->where(['pid'=>0])->order('order_id desc, id asc')->select();

		// print_r('<pre />');
		// print_r($cates);
		// die;
		$this->cates = $cates;


		if(cookie('cookie_id')){
			$cart_count = M('Cart')->where(['cookie_id'=>cookie('cookie_id')])->sum('count');
			$this->cart_count = $cart_count == '' ? 0 : $cart_count;
		}else{
			$this->cart_count = 0;
		}


		if(session('uid')){
			$this->session_user = $session_user = M('User')->find(session('uid'));
			// print_r($session_user);
		}


		$layer1 = M('Xiangce')->where(['layer1'=>1])->order('order_id desc, id desc')->select();
		foreach($layer1 as $k=>$v){
			$layer1[$k]['price'] = explode('|', explode('@', $v['shuxing'])[0])[1];
		}
		$this->layer1 = $layer1;
	}

	function checkUser(){
		if(empty(session('uid'))){
			$this->redirect('Passport/login');
		}
	}


}