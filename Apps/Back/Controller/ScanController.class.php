<?php
namespace Back\Controller;
use Think\Controller;
use Vendor\Unlimit;
class ScanController extends CommController {
	public function _initialize(){
			parent::_initialize();
			$this->products = M('Art')->order(['order_id desc, id desc'])->select();
	}


	function runScan(){
		if(I('get.id')){
			require_once('phpqrcode.php');
			
	
			$errorCorrectionLevel = 'L';	//容错级别 
			$matrixPointSize = 10;			//生成图片大小  
			$time = time();
			
			$count = I('get.count') == '' ? 5 : I('get.count');
			for($i=0; $i<$count; $i++){
				$lastid = M('Scan')->add(['prod_id'=>I('get.id'), 'add_time'=>$time]);

				//生成二维码图片
				$value = C('WEB_URL').U('Home/Index/tijiao', ['prod'=>I('get.id'), 'scan'=>$lastid]);
				// $filename = './Attached/scan/'.str_replace('.', '_',microtime(true)).'.png';
				$filename = './Attached/scan/'.I('get.id').'_'.$lastid.'.png';
				\QRcode::png($value,$filename , $errorCorrectionLevel, $matrixPointSize, 2); 

				M('Scan')->where(['id'=>$lastid])->save(['thumbs'=>$filename, 'url'=>$value]);
				
			  
				// $QR = $filename;//已经生成的原始二维码图片文件  
				// $QR = imagecreatefromstring(file_get_contents($QR));  
			  
				// //输出图片  
				// imagepng($QR, 'qrcode.png');  
				// imagedestroy($QR);
				// return '<img src="qrcode.png" alt="使用微信扫描支付">'; 
			}
			
			die(json_encode(['code'=>1]));
		}
	}

	function getChild(){
		if(I('get.id')){
			$lists = M('Cat')->where(['pid'=>I('get.id')])->order('order_id desc, id asc')->select();
			die(json_encode($lists));
		}
		
	}


	public function index(){
		$where = '`id` > 0 ';


		if(I('get.key')){
			$where.=' and `title` like "%'.I('get.key').'%"';
		}

		if(I('get.used') =='yes'){
			$where.=' and `is_used` = 1';
		}
		if(I('get.used') =='no'){
			$where.=' and `is_used` = 0';
		}

		if(I('get.prod_id')){
			$where.=' and `prod_id` = '.I('get.prod_id');
		}
		// print_r($where);
		$count =  M('Scan')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Scan')->where($where)->order('order_id asc,id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['prod_title'] = M('Art')->where(['id'=>$v['prod_id']])->getField('title');
		}
		$this->lists = $lists;
		// print_r(M('Scan')->_sql());
		$this->display();
		
	}
	function runCheck(){
		if(I('get.status')){
			M('Scan')->where(array('id'=>I('get.id')))->save(array('status'=>I('get.status')));
			die(json_encode(array('code'=>1)));
		}
	}
	public function add(){
		$this->display('add_tit_cont');
		
		
	}
	public function runAdd(){
		$a = M('Scan');
		if($a->create()){
				$a->add_time = I('post.pub_date') == '' ? time() :  strtotime(I('post.pub_date'));
				$a->pub_date = strtotime(I('post.pub_date'));
				$a->content = $_POST['content'];
				$a->order_id = 100;

				if($a->add()){
					//$this->show($a->_sql());
					die(json_encode(array('code'=>1)));
				}
		}
	}
	public function edit(){
		$this->res = $res = M('Scan')->find(I('get.id'));

		$this->display('edit_tit_cont');
	}
	public function runEdit(){
		$a = M('Scan');
		if($a->create()){
			$a->add_time =I('post.pub_date') == '' ? time() :  strtotime(I('post.pub_date'));
			$a->pub_date = strtotime(I('post.pub_date'));
			$a->content = $_POST['content'];

			$a->save();
			// $this->redirect('index', array('cid'=>I('post.cid'),'type'=>I('post.type')));
			die(json_encode(array('code'=>1)));
		}
	}
	function delAll(){
		if(I('post.id')){
			foreach(I('post.id') as $k=>$v){
				$res = M('Scan')->find($v);
				//删除图片
				if($res['thumbs']!=''){
					@unlink(realpath('.').'/'.$res['thumbs']);
				}
				M('Scan')->delete($res['id']);
			}
			die(json_encode(array('code'=>1)));
		}
	}
	public function del(){
		$res = M('Scan')->find(I('get.id'));
		//删除图片
		if($res['thumbs']!=''){
			@unlink(realpath('.').'/'.$res['thumbs']);
		}
		if(M('Scan')->delete(I('get.id'))){
			die(json_encode(array('code'=>1)));
		}
	}
	public function runOrder(){
		M('Scan')->where(array('id'=>I('get.id')))->save(array('order_id'=>I('get.order_id')));
		die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}
	public function runRecom(){
		$res = M('Scan')->find(I('get.id'));
		if($res['is_recom']==1){
			M('Scan')->where(array('id'=>$res['id']))->save(array('is_recom'=>0));
		}else{
			M('Scan')->where(array('id'=>$res['id']))->save(array('is_recom'=>1));
		}
		die(json_encode(array('code'=>1, 'msg'=>'操作成功')));
	}

}