<?php
namespace Back\Controller;
use Think\Controller;

class QuanController extends CommController {
	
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

		if(I('get.type') == 'daishiyong'){
			$where.=' and `is_duihuan` = 0';
		}else if(I('get.type') == 'yizengsong'){
			$where.=' and `uid_from` > 0';
		}else if(I('get.type') == 'yiduihuan'){
			$where.=' and `is_duihuan` = 1';
		}


		$count =  M('Quan')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Quan')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('username');
			$lists[$k]['prod_text'] = M('Xiangce')->where(['id'=>$v['quan_prod_id']])->getField('title');
			$lists[$k]['uid_from_text'] = M('User')->where(['id'=>$v['uid_from']])->getField('username');
			$lists[$k]['is_zengsong_text'] = $v['uid_from'] > 0 ?  '是' : '否';
			$lists[$k]['is_duihuan_text'] = $v['is_duihuan'] == 1 ?  '是' : '否';
		}
		$this->lists =$lists;
		$this->display();	
	}



	
	public function del(){
		$res = M('Quan')->find(I('get.id'));
		
		//删除图片
		// if($res['thumbs']!=''){
		// 	@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		// }

		 M('Quan')->where(['id'=>$res['id']])->delete();
		
		// M('Quan')->where(['id'=>$res['id']])->save(['is_del'=>1]);
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}