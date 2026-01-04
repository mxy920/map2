<?php
namespace Back\Controller;
use Think\Controller;

class TixianController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}

	function runCheck(){
		$res =M('Tixian_flow')->find(I('get.id'));

		M('Tixian_flow')->where(['id'=>$res['id']])->save(['is_check'=>1]);

		//加入流水，审核提现时已经扣过余额，这里不用再扣
		M('Bonus_flow')->add([
				'amount'=>$res['amount'],
				'add_time'=>time(),
				'uid'=>$res['uid'],
				'desc'=>'提现审核通过',
				'amount_type' => '-',
				'zijin_type' => 'cash_tixian_checked',
			]);

		redirect($_SERVER['HTTP_REFERER']);
	}

	public function index(){

		$where = '`id`>0';
		if(I('get.key')){
			if($res = M('User')->where(['logname'=>I('get.key')])->find()){
				$where .=' and `uid` = '.$res['id'];
			}else{
				$where .=' and `id` < 0';
			}
			
		}

		if(I('get.sta') == 'pingbi'){
			$where.=' and `is_del` = 1';
		}else{
			$where.=' and `is_del` = 0';
		}


		$count =  M('Tixian_flow')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Tixian_flow')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('logname');
			$lists[$k]['uid_username'] = M('User')->where(['id'=>$v['uid']])->getField('username');
			$lists[$k]['bank'] = M('Bank')->where(['uid'=>$v['uid']])->find();
		}
		// print_r("<pre />");
		// print_r($lists);
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Tixian_flow')->find(I('get.id'));
		
		//删除图片
		// if($res['thumbs']!=''){
		// 	@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		// }

		// M('Cart')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Tixian_flow')->where(['id'=>$res['id']])->save(['is_del'=>1]);
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}