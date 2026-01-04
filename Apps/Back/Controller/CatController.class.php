<?php
namespace Back\Controller;
use Think\Controller;
require('Unlimit.class.php');
class CatController extends CommController {
	function _initialize(){
	}

	function useQuan(){

		if(I('get.id')){
			$c = M('Cat')->find(I('get.id'));
			// print_r($c);
			if($c['use_quan'] == 0){
				M('Cat')->where(['id'=>I('get.id')])->save(['use_quan'=>1]);
			}else{
				M('Cat')->where(['id'=>I('get.id')])->save(['use_quan'=>0]);	
			}
			die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		}
	}


	public function index(){
		$cat = M('Cat')->order('order_id desc, id asc')->select();
		$this->allCat = $allCat =  \Unlimit::getAllCat($cat,0);
		$this->display();
	}
	public function add(){
		$this->display();
	}
	public function runAdd(){
		$c = M('Cat');
		if($c->create()){
			$c->order_id=100;
			$c->content = $_POST['content'];
			if($c->add()){
				die(json_encode(array('code'=>1, '')));
			}else{
				die(json_encode(array('code'=>0, '')));
			}
		}
	}
	public function edit(){
		$this->res = $res = M('Cat')->find(I('get.id'));
		$this->display();
	}
	public function runEdit(){
		$c = M('Cat');
		if($c->create()){
			$c->content = $_POST['content'];
			if($c->save()){
				die(json_encode(array('code'=>1, '')));
			}else{
				die(json_encode(array('code'=>0, '')));
			}
		}
	}
	public function del(){
		//检查内容
		$cat_art = M('Art')->where(array('cat_id'=>I('get.id')))->find();
		if($cat_art){
			die(json_encode(array('code'=>0, 'msg'=>'请先删除本栏目内容')));
		}
		//检查子栏目
		if(M('Cat')->where(array('pid'=>I('get.id')))->find()){
			die(json_encode(array('code'=>0, 'msg'=>'请先删除子栏目')));
		}else{
			if(M('Cat')->delete(I('get.id'))){
				die(json_encode(array('code'=>1, 'msg'=>'删除成功')));
			}else{
				die(json_encode(array('code'=>0, 'msg'=>'删除失败')));
			}
		}
	}
	public function runOrder(){
		M('Cat')->where(array('id'=>I('get.id')))->save(array('order_id'=>I('get.order_id')));
		die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}
	//数组元素形式（多维）
	public function getChildArr($pid){
		$sub = M('Cat')->where(array('pid'=>$pid))->select();
		if(count($sub)>0){
			for($i=0;$i< count($sub);$i++){
				$arr[$i]['name']=$sub[$i]['name'];
				$arr[$i]['list']= $this->getChildArr($sub[$i]['id']);
			}
		}
		return $arr;
	}
	//字符串形式
	public function getChildStr($pid,$indent=1){
		$sub = M('Cat')->where(array('pid'=>$pid))->select();
		if(count($sub)>0){
			for($i=0;$i< count($sub);$i++){
				$str .= str_repeat('|--', $indent);
				$str .=$sub[$i]['name'].'<br />';
				$str .= $this->getChildStr($sub[$i]['id'],$indent+1);
			}
		}
		return $str;
	}
}