<?php
namespace Back\Controller;
use Think\Controller;

class HuzhuanController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}

	function runCheck(){
		M('Huzhuan')->where(['id'=>I("get.id")])->save(['is_check'=>1]);
		redirect($_SERVER['HTTP_REFERER']);
	}

	public function index(){

		$where = '`id`>0';
		if(I('get.key')){
			if(I('get.type')=='chu'){
				if($res = M('User')->where(['logname'=>I('get.key')])->find()){
					$where .=' and `from_uid` = '.$res['id'];
				}else{
					$where .=' and `id` < 0';
				}
			}else if(I('get.type')=='ru'){
				if($res = M('User')->where(['logname'=>I('get.key')])->find()){
					$where .=' and `to_uid` = '.$res['id'];
				}else{
					$where .=' and `id` < 0';
				}
			}
			
		}
		$lists =  M('Huzhuan')->where($where)->order('id desc')->select();
		foreach($lists as $k=>$v){
			$lists[$k]['from_uid_text'] = M('User')->where(['id'=>$v['from_uid']])->getField('logname');
			$lists[$k]['to_uid_text'] = M('User')->where(['id'=>$v['to_uid']])->getField('logname');
		}
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		M('Huzhuan')->delete(I('get.id'));
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}