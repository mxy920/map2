<?php
namespace Back\Controller;
use Think\Controller;

class ZijinController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}


	public function index(){

		$where = '`id`>0';
		if(I('get.key')){
			if(I('get.key') == '管理员'){
				$where .=' and `uid` = 0';
			}else if($users = M('User')->where('`username` like "%'.I('get.key').'%"')->select()){
				$ids=[];
				foreach($users as $k=>$v){
					$ids[]=$v['id'];
				}
				if($ids){
					$where .=' and `uid` in('.implode(',', $ids).') ';
				}
				
			}else{
				$where .=' and `id` < 0';
			}
			
		}

		if(I('get.start_time')){
			$where .=' and `add_time` >='.strtotime(I('get.start_time'));
		}


		if(I('get.end_time')){
			$where .=' and `add_time` <='.(strtotime(I('get.end_time'))+24*3600);
		}

		// echo($where);

		$bonus_all = M('Zijin_flow')->where($where)->sum('amount');
		$this->bonus_all = $bonus_all == '' ? 0 : $bonus_all;

		$count =  M('Zijin_flow')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Zijin_flow')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = $v['uid'] == 0 ? '管理员' : M('User')->where(['id'=>$v['uid']])->getField('username');
			$lists[$k]['fahuo_text'] = M('Region_province')->where(['PROVINCE_CODE'=>$v['province_fahuo']])->getField('short_name')
									.M('Region_city')->where(['CITY_CODE'=>$v['city_fahuo']])->getField('short_name')
									.M('Region_area')->where(['AREA_CODE'=>$v['area_fahuo']])->getField('short_name');
			$lists[$k]['set_uid_text'] =  M('User')->where(['id'=>$v['set_uid']])->getField('username');
			if(strpos($v['amount'],'.') !== false){
				$lists[$k]['amount'] = sprintf("%.2f",$v['amount']);
			}
			
		}
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Zijin_flow')->find(I('get.id'));
		
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}

		M('Cart')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Zijin_flow')->delete(I('get.id'));
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}