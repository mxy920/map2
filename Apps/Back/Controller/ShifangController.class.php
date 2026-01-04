<?php
namespace Back\Controller;
use Think\Controller;

class ShifangController extends CommController {
	public function _initialize(){
		parent::_initialize();

	}

	function searchLingyang(){
		if(trim(I('get.logname'))){
			if(!$user = M('User')->where(['logname'=>trim(I('get.logname'))])->find()){
				die(json_encode(['code'=>0,'msg'=>'没有找到该用户']));
			}

			$lists = M('Lingyang')->where(['uid'=>$user['id']])->select();
			foreach($lists as $k=>$v){
				$lists[$k]['add_time'] = date('Y-m-d H:i:s', $v['add_time']);
			}
			die(json_encode($lists));

		}
	}


	//个人释放test
	function personShifang($id , $count, $shifang_time){
		$res = M('Lingyang')->find($id);
		$user = M('User')->find($res['uid']);
		$dai_shifang_person =  $count;
		if($user['daishifang_eggs'] > $dai_shifang_person){
			M('User')->where(['id'=>$user['id']])->setDec('daishifang_eggs', $dai_shifang_person);
			M('User')->where(['id'=>$user['id']])->setInc('eggs', $dai_shifang_person);
			//累加产蛋天数
			M('Lingyang')->where(['id'=>$res['id']])->setInc('chandan_days');

			//记录流水
			$b = M('Bonus_flow');
			$b->amount =  $dai_shifang_person;
			$b->amount_type = '+';
			$b->add_time = $shifang_time;
			$b->uid =$user['id'];
			$b->zijin_type =  'egg_grsf';
			$b->desc = '个人释放';
			$b->add();
		}
		
	}


	function runAdd(){
		// print_R($_POST);

		if(!$user = M('User')->where(['logname'=>I('post.logname')])->find()){
			die(json_encode(['code'=>0,'msg'=>'没有找到该用户']));
		}

		$lingyang_id = I('post.lingyang_id');
		$shifang_time = strtotime(I('post.shifang_time'));

		//释放到流水
		if($lingyang_id){
			foreach($lingyang_id as $k=>$v){
				//$k为对应lingyang的id，$v为设置的要释放的数量 , $shifang_time为设置的释放时间
				$this->personShifang($k, $v, $shifang_time);
			}
		}

		//记录
		$s = M('Shoudong');
		$s->create();
		$s->uid = $user['id'];
		$s->shifang_time =$shifang_time;
		$s->add_time = time();
		$last_id = $s->add();

		//关联详情
		if($lingyang_id){
			foreach($lingyang_id as $k=>$v){
				//$k为对应lingyang的id，$v为设置的要释放的数量 , $shifang_time为设置的释放时间
				M('Shoudong_detail')->add(['lingyang_id'=>$k, 'zhuijia_count'=>$v, 'shoudong_id'=>$last_id, 'add_time'=>time()]);
			}
		}
		


		die(json_encode(['code'=>1,'msg'=>'操作成功']));

	}
	
	public function index(){
		$where = '`id` > 0';


		if(I('get.key')){
			$where.=' and `title` like "%'.I('get.key').'%"';
		}
		// print_r($where);
		$count =  M('Shoudong')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Shoudong')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['logname'] = M('User')->where(['id'=>$v['uid']])->getField('logname');
		}
		$this->lists = $lists;
		$this->display();	
	}


	function view(){
		if(I('get.id')){
			$res= M('Shoudong')->find(I('get.id'));
			$res['logname']= M('User')->where(['id'=>$res['uid']])->getField('logname');
			$res['detail'] = M('Shoudong_detail')->where(['shoudong_id'=>$res['id']])->select();
			foreach($res['detail'] as $k=>$v){
				$res['detail'][$k]['lingyang'] = M('Lingyang')->field('count, add_time, chandan_days')->find($v['lingyang_id']);
			}
			// print_r('<pre />');
			// print_r($res);
			$this->res = $res;
			$this->display();
		}
	}
	


}