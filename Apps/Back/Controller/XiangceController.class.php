<?php
namespace Back\Controller;
use Think\Controller;
use Vendor\Unlimit;

class XiangceController extends CommController {
	public function _initialize(){
			parent::_initialize();
			if(I('get.cid')){
				$fenlei = M('Cat')->where(['pid'=>I('get.cid')])->order('order_id desc, id asc')->select();
				// print_r('<pre />');
				// print_r($fenlei);
				// print_r(M('Cat')->_sql());
				// print_r($fenlei);
				$this->fenlei = $fenlei;	
			}

			$this->huodong = M('Art')->where(['cat_id'=>708])->field('id, title')->order('order_id desc, id desc')->select();
			
	}


	function changeHuodong(){
		M('Xiangce')->where(['id'=>I('get.prod_id')])->save(['huodong_id'=>I('get.huodong_id')]);
		die(json_encode(['code'=>1]));
	}


	
	public function index(){
		$where = '`cat_id` = '.I('get.cid');
		if(I('get.fenlei')){
			$where.=' and `fenlei_id` = "'.I('get.fenlei').'"';
		}

		if(I('get.key')){
			$where.=' and `title` like "%'.I('get.key').'%"';
		}


		if(I('get.fenlei2')){
			$where.=' and `fenlei2_id`  ='.I('get.fenlei2');
		}


		// print_r($where);
		// die;

		$count =  M('Xiangce')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Xiangce')->where($where)->order('order_id desc,id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['fenlei'] = M('Cat')->find($v['fenlei_id']);
			$lists[$k]['fenlei2'] = M('Cat')->find($v['fenlei2_id']);
			//颜色|价格|上架@颜色|价格|上架@颜色|价格|上架
			$lists[$k]['shuxing'] = explode('@', $v['shuxing']);
			foreach($lists[$k]['shuxing'] as $k2=>$v2){
				//颜色|价格|上架
				$lists[$k]['shuxing'][$k2]=explode('|', $v2);
				//[颜色,价格,上架]
				$lists[$k]['shuxing'][$k2]['kucun_text'] = explode('|',$v['kucun'])[$k2];
			}
		}


		// print_r($lists);

		$this->lists = $lists;


		// print_r(M('Xiangce')->_sql());
		if(I('get.cid') == 750){
			$this->display('index_sj');
		}else{
			$this->display();
		}
	}

	public function lineindex(){
		//$where = '`cat_id` = '.I('get.cid');
		$where = '1';
		if(I('get.fenlei')){
			$where.=' and `fenlei_id` = "'.I('get.fenlei').'"';
		}

		if(I('get.key')){
			$where.=' and `title` like "%'.I('get.key').'%"';
		}

		if(I('get.fenlei2')){
			$where.=' and `fenlei2_id`  ='.I('get.fenlei2');
		}

		$count =  M('Xiangce')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Xiangce')->where($where)->order('order_id desc,id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['fenlei'] = M('Cat')->find($v['fenlei_id']);
			$lists[$k]['fenlei2'] = M('Cat')->find($v['fenlei2_id']);
			//颜色|价格|上架@颜色|价格|上架@颜色|价格|上架
			$lists[$k]['shuxing'] = explode('@', $v['shuxing']);
			foreach($lists[$k]['shuxing'] as $k2=>$v2){
				//颜色|价格|上架
				$lists[$k]['shuxing'][$k2]=explode('|', $v2);
				//[颜色,价格,上架]
				$lists[$k]['shuxing'][$k2]['kucun_text'] = explode('|',$v['kucun'])[$k2];
			}
		}

        $location=M('Cat')->where(1)->select();
		// print_r($lists);
        $this->location = $location;
		$this->lists = $lists;


		// print_r(M('Xiangce')->_sql());
		if(I('get.cid') == 750){
			$this->display('index_sj');
		}else{
			$this->display();
		}
	}
	
	public function add(){
		$this->link_id = time();
        $location=M('Cat')->where(1)->select();
		// print_r($lists);
        $this->location = $location;
		$this->display();
	}
	
	public function runAdd(){

		$a = M('Xiangce');
		if($a->create()){
				$a->add_time = I('post.pub_date') == '' ? time() :  strtotime(I('post.pub_date'));
				//$a->pub_date = strtotime(I('post.pub_date'));
				$a->content = $_POST['content'];

				//颜色|会员价|市场价|成本价@颜色|会员价|市场价|成本价@颜色|会员价|市场价|成本价
				if(I('post.color')){
					$str = '';
					foreach(I('post.color') as $k=>$v){
						$str .=I('post.color')[$k].'|'.I('post.price')[$k].'|'.I('post.price_shichang')[$k].'|'.I('post.price_chengben')[$k].'@';
					}

					$a->shuxing = substr($str, 0, -1);
				}
				$a->order_id = 100;

				if($a->add()){
					//$this->show($a->_sql());
					die(json_encode(array('code'=>1)));
				}
		}

	}


	function picDel(){

		$res = M('Xiangce_pic')->find(I('get.id'));
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}
		
		 M('Xiangce_pic')->delete(I('get.id'));

		 $ret_lists = M('Xiangce_pic')->where(array('link_id'=>$_GET['linkid']))->order('id asc')->select();

		 // print_r(M('Xiangce_pic')->_sql());

		 $retArr = array(
			'code'=> 1,
			'ret_lists' => $ret_lists
		);

		 echo(json_encode($retArr));


	}
	

	
	public function edit(){
		$this->res = $res = M('Xiangce')->find(I('get.id'));
		$this->link_id = $res['link_id'];
		// $this->fenlei = M('Cat')->find($res['fenlei_id']);
		$this->xiangce = M('Xiangce_pic')->where(array('link_id'=>$res['link_id']))->order('id asc')->select();


		$this->fenlei2 = M("Cat")->where(['pid'=>$res['fenlei_id']])->order('order_id desc, id asc')->select();

		//颜色|价格|库存@颜色|价格|库存@颜色|价格|库存
		$shuxing = explode('@', $res['shuxing']);
		foreach($shuxing as $k=>$v){
			$shuxing[$k]=explode('|', $v);
		}

		$this->shuxing = $shuxing;

		$this->display();
	}
	
	public function runEdit(){

		$x= [I('post.sheng_uid'), I('post.shi_uid'), I('post.qu_uid'), I('post.xiang_uid')];
		foreach($x as $k=>$v){
			if($v!=''){
				$x2[]=$v;
			}
		}

		if(count($x2) != count(array_unique($x2))){
			die(json_encode(['code'=>0,'msg'=>'代理设置不能相同']));
		}

		$a = M('Xiangce');
		if($a->create()){
			$a->add_time =I('post.pub_date') == '' ? time() :  strtotime(I('post.pub_date'));
			//$a->pub_date = strtotime(I('post.pub_date'));
			$a->content = $_POST['content'];
			//颜色|价格|库存@颜色|价格|库存@颜色|价格|库存
			if(I('post.color')){
				$str = '';
				foreach(I('post.color') as $k=>$v){
					$str .=I('post.color')[$k].'|'.I('post.price')[$k].'|'.I('post.price_shichang')[$k].'|'.I('post.price_chengben')[$k].'@';
				}

				$a->shuxing = substr($str, 0, -1);
			}

			$a->save();
			die(json_encode(array('code'=>1)));
		}
	}
	
	
	public function del(){
		$res = M('Xiangce')->find(I('get.id'));
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		}
		
		if(M('Xiangce')->delete(I('get.id'))){
			die(json_encode(array('code'=>1)));
		}
	}
	
	
	public function runOrder(){
		M('Xiangce')->where(array('id'=>I('get.id')))->save(array('order_id'=>I('get.order_id')));	
		die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}


	function runShouqin(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_shouqin']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_shouqin'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_shouqin'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}


	function runNew(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_new']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_new'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_new'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}


	

	function runLayer(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res[I('get.flag')]==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array(I('get.flag')=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array(I('get.flag')=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

	function runRecom(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_recom']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_recom'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_recom'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

	function runRoll(){
		$res = M('Xiangce')->find(I('get.id'));	
		if($res['is_roll']==1){
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_roll'=>0));	
		}else{
			M('Xiangce')->where(array('id'=>$res['id']))->save(array('is_roll'=>1));		
		}
		// die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
		redirect($_SERVER['HTTP_REFERER']);
	}

}