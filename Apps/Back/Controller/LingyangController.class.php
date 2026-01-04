<?php
namespace Back\Controller;
use Think\Controller;

class LingyangController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}

	function runJishu(){
		if(I('get.id')){
			$res = M('Lingyang')->find(I('get.id'));
			M('Lingyang')->where(['id'=>$res['id']])->save(['jishu'=>I('get.count')]);
			M('User')->where(['id'=>$res['uid']])->setInc('daishifang_eggs', I('get.count'));

			die(json_encode(['code'=>1,'msg'=>'操作成功']));
		}
	}


	public function index(){

		$where = '`id`>0';
		if(I('get.key')){
			if($users = M('User')->where('`logname` like "%'.I('get.key').'%"')->select()){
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


		$count =  M('Lingyang')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists =  M('Lingyang')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			//检查今天是否签到
			$valid_qiandao = 0;
			$w = '`uid` = '.$v['uid'].' and `add_time`>'.strtotime(date('Y-m-d 00:00:00')). ' and `add_time`<'.(strtotime(date('Y-m-d 00:00:00'))+24*3600);
			$qd = M('Qiandao')->where($w)->find();
			if($qd){
				$valid_qiandao = 1;
			}

			//检查30天内是否有效消费
			$valid_xiaofei = 0;
			$last_pay_time = M('User')->where(['id'=>$v['uid']])->getField('last_pay_time');
			if($last_pay_time > (time()-30*24*3600)){
				$valid_xiaofei = 1;
			}

			//产蛋天数
			// $t1 = strtotime(date('Y-m-d', $v['add_time']));
			// $t2 = strtotime(date('Y-m-d', time()));
			// $days = ($t2-$t1)/(24*3600);
			// $lists[$k]['days'] = $days;
			// $lists[$k]['xiaohao'] = $v['count']*$this->setting['egg_weiyang']['value'];
			//最后一次喂养时间若在15天内
			if($v['last_weiyang_time'] > (time()-15*24*3600) && $valid_qiandao == 1 && $valid_xiaofei == 1){
				$lists[$k]['chandan_status'] = '<span style="color:#00d867;">产蛋中</span>';
			}else{
				$lists[$k]['chandan_status'] = '<span style="color:#f00;">停止中</span>';
			}

			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('logname');


		}

		// print_r($lists);
		$this->lists =$lists;
		$this->display();	
	}
}