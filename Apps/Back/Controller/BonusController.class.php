<?php
namespace Back\Controller;
use Think\Controller;

class BonusController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
		$bonus_today = M('Bonus_flow')->where('`add_time` >='.strtotime(date('Y-m-d')).' and `add_time` <='.(strtotime(date('Y-m-d'))+24*3600))->sum('amount');
		$this->bonus_today = $bonus_today == '' ? 0 : round($bonus_today, 2);
	}


	public function index(){

		$this->L1=M('User')->where(['level'=>1])->count();
		$this->L2=M('User')->where(['level'=>2])->count();
		$this->L3=M('User')->where(['level'=>3])->count();
		$this->L4=M('User')->where(['level'=>4])->count();
		$this->L5=M('User')->where(['level'=>5])->count();


		$where = '`id`>0';
		if(I('get.key')){
			if($users = M('User')->where('`username` like "%'.I('get.key').'%"')->select()){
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

		if(I('get.type')){
			$where .= ' and `desc`  like "%'.I('get.type').'%"';
		}

		// echo($where);

		$bonus_all = M('Bonus_flow')->where($where)->sum('amount');
		$this->bonus_all = $bonus_all == '' ? 0 : $bonus_all;

		$count =  M('Bonus_flow')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Bonus_flow')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('username');
			// $v['amount'] = '30.769230769231';
			if(strpos($v['amount'],'.') !== false){
				$lists[$k]['amount'] = sprintf("%.2f",$v['amount']);
			}
			
		}
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Bonus_flow')->find(I('get.id'));
		
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}

		M('Cart')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Bonus_flow')->delete(I('get.id'));
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}