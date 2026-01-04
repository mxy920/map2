<?php
namespace Back\Controller;
use Think\Controller;
class UserController extends CommController {
	public function _initialize(){
		parent::_initialize();
	}

	public function add(){
		$this->display();
	}
	public function runAdd(){
		$u = M('User');

		if(!$u->where(array('my_invite_code'=>I('post.from_invite_code')))->find()){
			die(json_encode(array('code'=>0, 'msg'=>'推荐码错误')));
		}


		if($u->where(array('username'=>I('post.username')))->find()){
			die(json_encode(array('code'=>0, 'msg'=>'此用户名已被注册')));
		}


		if(I('post.password') != I('post.password2')){
			die(json_encode(array('code'=>0, 'msg'=>'密码输入不一致')));
		}

		if($u->create()){
			$u->add_time = time();
			$u->password = md5(I('post.password'));

			//设置他本人邀请码
			$rand = mt_rand(100000, 999999);
			while(M('User')->where(['my_invite_code'=>$rand])->find()){
				$rand = mt_rand(100000, 999999);
			}

			$u->my_invite_code = $rand;

			if($lastid = $u->add()){
				die(json_encode(array('code'=>1, 'msg'=>'注册成功')));
			}else{
				die(json_encode(array('code'=>0, 'msg'=>'注册失败，请您重新注册')));
			}
		}

	}
	public function index(){
		//id=355为系统推荐人
		$where = '`id`  > 0 ';

		$where .=' and `id` <> 406';
		if(trim(I('get.key'))){
			$where .= ' and  (`logname` like "%'.trim(I('get.key')).'%"  or `username` like "%'.trim(I('get.key')).'%" )';
		}


		if(I('get.type')){
			$where .= ' and `vip_type` ="'.I('get.type').'"';
		}


		$count =  M('User')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('User')->where($where )->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		// foreach($lists as $k=>$v){

		// }
		// print_r('<pre />');
		// print_r($lists);
		$this->lists = $lists;
		$this->display();
	}
	public function toExcel(){
		$where = '`id` >0 ';
		$lists = M('User')->where($where )->order('id desc')->limit(1000)->select();
		header("Content-Type: application/vnd.ms-excel;charset=UTF-8");
		header("Content-Disposition: attachment; filename=".iconv('utf-8', 'gb2312', '用户管理_'). date('Y-m-d').".xls");
		header("Pragma: no-cache");
		header("Expires: 0");
		echo("<meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\"/>");
		echo('<table border=1>');
		echo('<tr><th>姓名</th><th>加入时间</th></tr>');
		foreach ($lists as $k=>$v){
			echo('<td  width="300" align="center">'.$v['nickname'].'</td>');
			echo('<td width="200" align="center">&nbsp; '.date('Y-m-d H:i', $v['add_time']).'</td></tr>');
		}
		echo('</table>');
	}
	function delAll(){
		if(I('post.id')){
			foreach(I('post.id') as $k=>$v){
				$res = M('User')->find($v);
				//删除图片
				if($res['thumbs']!=''){
					@unlink(realpath('.').'/Attached/'.$res['thumbs']);
				}
				M('User')->delete($res['id']);
			}
			die(json_encode(array('code'=>1)));
		}
	}
	public function del(){
		$res = M('User')->find(I('get.id'));
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);
		}
		M('User')->delete(I('get.id'));
		die(json_encode(array('code'=>1)));
	}
	public function isRecom(){
		$res = M('User')->find(I('get.id'));
		if($res['is_recom'] == 1){
			M('User')->where(array('id'=>$res['id']))->save(array('is_recom'=>0));
		}else{
			M('User')->where(array('id'=>$res['id']))->save(array('is_recom'=>1));
		}
		redirect($_SERVER['HTTP_REFERER']);
	}





	public function edit(){
		$res = M('User')->find(I('get.id'));
		$this->res = $res;
		$this->display();
	}
	public function runEdit(){
		$t = M('User');
		$t->create();
		// $t->add_time = time();
		if(I('post.password')!=''){
			$t->password = md5(I('post.password'));
		}else{
			unset($t->password);
		}
		$t->save();
		die(json_encode(array('code'=>1)));
	}


	public function runOrder(){
			M('User')->where(array('id'=>I('get.id')))->save(array('order_id'=>I('get.order_id')));
			die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}
}