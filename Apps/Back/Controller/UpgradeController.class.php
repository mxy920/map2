<?php
namespace Back\Controller;
use Think\Controller;

class UpgradeController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}


	public function index(){

		$where = '`id`>0';
		if(I('get.key')){
			if($res = M('User')->where(['logname'=>trim(I('get.key'))])->find()){
				$where .=' and `uid` = '.$res['id'];
			}else{
				$where .=' and `id` < 0';
			}
			
		}


		if(I('get.type')=='old'){
			$where.=' and `old_level` = '.I('get.level');
		}else if(I('get.type')=='new'){
			$where.=' and `new_level` = '.I('get.level');
		}

		$count =  M('Upgrade')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Upgrade')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('logname');
		}
		$this->lists =$lists;
		$this->display();	
	}

}