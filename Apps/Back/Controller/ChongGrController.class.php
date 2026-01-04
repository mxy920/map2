<?php
namespace Back\Controller;
use Think\Controller;

class ChongGrController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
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

		if(I('get.start_time')){
			$where .=' and `add_time` >='.strtotime(I('get.start_time'));
		}


		if(I('get.end_time')){
			$where .=' and `add_time` <='.(strtotime(I('get.end_time'))+24*3600);
		}

		$count =  M('Chongzhi')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Chongzhi')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('logname');
		}
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Chongzhi')->find(I('get.id'));
		
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}

		M('Cart')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Chongzhi')->delete(I('get.id'));
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}