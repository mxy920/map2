<?php
namespace Back\Controller;
use Think\Controller;

class QiandaoController extends CommController {
	
	public function _initialize(){
		parent::_initialize();
	}



	public function index(){
		$where = '`id`>0';
		if(trim(I('get.key'))){
			if($res = M('User')->where(['username'=>trim(I('get.key'))])->find()){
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

		$count =  M('Qiandao')->where($where)->count();
		$page = new \Think\Page($count,15);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Qiandao')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('username');
		}
		$this->lists =$lists;
		$this->display();	
	}


	public function toExcel(){
		$where = '`id`>0';
		if(trim(I('get.key'))){
			if($res = M('User')->where(['logname'=>trim(I('get.key'))])->find()){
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

		$count =  M('Qiandao')->where($where)->count();
		$page = new \Think\Page($count,5000);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Qiandao')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['uid_text'] = M('User')->where(['id'=>$v['uid']])->getField('logname');
		}


		header("Content-Type: application/vnd.ms-excel;charset=UTF-8"); 
		header("Content-Disposition: attachment; filename=".iconv('utf-8', 'gb2312', '签到_'). date('Y-m-d').".xls");   
		header("Pragma: no-cache");   
		header("Expires: 0");   
		echo("<meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\"/>"); 
		
		echo('<table border=1>');
		echo('<tr><th >ID</th><th>用户ID</th><th>用户</th><th>时间</th></tr>');
		foreach ($lists as $k=>$v){
			echo('<tr><td  width="100" align="center">'.$v['id'].'</td>');
			echo('<td width="100" align="center">'.$v['uid'].'</td>');
			echo('<td width="200" align="center">'.$v['uid_text'].'</td>');
			echo('<td width="300" align="center">'.date('Y-m-d H:i:s', $v['add_time']).'</td></tr>');
		}
		echo('</table>');
		
	}
}


