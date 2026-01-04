<?php
namespace Back\Controller;
use Think\Controller;
class ToolsController extends Controller {
	public function verify(){
		$config =    array(
			'imageW' => 140,
			'imageH' => 35,
			'fontSize'=>18,
			 'length'      =>    4,     // 验证码位数
			 );
		$verify = new \Think\Verify($config);
		$verify->entry();
	}

	function getSqfwzxs(){
		// print_r($_GET);
		$lists =M('Art')->where(['cat_id'=>753, 'province'=>I('get.province'), 'city'=>I('get.city'), 'area'=>I('get.area')])->order('order_id desc, id desc')->select();
		die(json_encode($lists));
	}


	function getCitys(){
		if(I('get.province')){
			$lists = M('Region_city')->where(['PROVINCE_CODE'=>I('get.province')])->field('city_code, short_name')->select();
			die(json_encode($lists));
		}
	}


	function getAreas(){
		if(I('get.city')){
			$lists = M('Region_area')->where(['CITY_CODE'=>I('get.city')])->field('area_code, short_name')->select();
			die(json_encode($lists));
		}
	}

	function getStreets(){
		if(I('get.area')){
			$lists = M('Region_street')->where(['AREA_CODE'=>I('get.area')])->field('street_code, short_name')->select();
			die(json_encode($lists));
		}
	}
		//获取子分类
	function getCat(){
		if(I('get.id')){
			die(json_encode(M('Cat')->where(['pid'=>I('get.id')])->order('id asc')->select()));
		}
	}


		//获取子分类
	function getJhd(){
		if(I('get.id')){
			die(json_encode(M('Jiaohuodi')->where(['pid'=>I('get.id')])->order('order_id desc, id asc')->select()));
		}
	}
	public function test(){
		$this->display();
	}
	public function runUpload(){
		$upload = new \Think\Upload();
		$upload->maxSize   =     10*1000*1000;// 2m
			$upload->exts      =     array('jpg', 'gif', 'png', 'jpeg');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$upload->savePath  =     'thumbs/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
	public function runUploadMulti(){
		$upload = new \Think\Upload();
		$upload->maxSize   =     2*1000*1000;// 500K
			$upload->exts      =     array('jpg', 'gif', 'png', 'jpeg');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			//$save_folder = session('uid') == '' ? 'thumbs' : session('uid');
			$save_folder = 'thumbs';
			$upload->savePath  = $save_folder.'/'; // 设置附件上传（子）目录
			//$upload->autoSub = 0;
		//上传文件
			$info   =   $upload->upload();
			if(count($info)>0){
				foreach($info as $k=>$v){
					M('Xiangce_pic')->add(array(
						'thumbs'=>$v['savepath'].$v['savename'],
						'link_id'=>$_GET['linkid']
						));
				}
			}
			if(!$info) {
				$tips = $upload->getError();
			}else{
				$tips = "OK";
			}
			$ret_lists = M('Xiangce_pic')->where(array('link_id'=>$_GET['linkid']))->order('id asc')->select();
			$retArr = array(
				'msg'=> $tips,
				'ret_lists' => $ret_lists
				);
			echo(json_encode($retArr));
		}
		public function runUploadPDF(){
			$upload = new \Think\Upload();
		$upload->maxSize   =    1000*1000*1000;// 2m
			$upload->exts      =     array('rar', 'zip', 'pdf');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$upload->savePath  =     'thumbs/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'info'=>$info,
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
	public function runUploadSucai(){
		$upload = new \Think\Upload();
		$upload->maxSize   =    1000*1000*1000;// 2m
			$upload->exts      =     array('rar', 'zip', 'ppt','pptx','psd','jpg','png');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$upload->savePath  =     'thumbs/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
	public function runUploadVideo(){
		$upload = new \Think\Upload();
		$upload->maxSize   =    1000*1000*1000;// 2m
			$upload->exts      =     array('mp4');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$upload->savePath  =     'thumbs/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
	public function runUploadMusic(){
		$upload = new \Think\Upload();
		$upload->maxSize   =    1000*1000*1000;// 2m
			$upload->exts      =     array('mp3');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$upload->savePath  =     'thumbs/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
		//取得商品二级分类
	public function getCat2(){
		if(I('get.id')){
			echo(json_encode(M('Cat')->where(array('pid'=>I('get.id')))->order('order_id desc, id asc')->select()));
		}
	}
	public function up(){
		if ($_FILES["file"]["error"] > 0)
		{
			echo "Error: " . $_FILES["file"]["error"] . "<br />";
		}
		else
		{
			echo "Upload: " . $_FILES["file"]["name"] . "<br />";
			echo "Type: " . $_FILES["file"]["type"] . "<br />";
			echo "Size: " . ($_FILES["file"]["size"] / 1024) . " Kb<br />";
			echo "Stored in: " . $_FILES["file"]["tmp_name"];
		}
	}
	public function runUploadPic(){
		$upload = new \Think\Upload();
		$upload->maxSize   =     10*1000*1000;// 2m
			$upload->exts      =     array('jpg', 'gif', 'png', 'jpeg');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$save_folder = I('get.folder')!='' ? I('get.folder') : 'thumbs';
			$upload->savePath  =     $save_folder.'/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide']['savepath'].$info['thumbs_hide']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
	public function runUploadPic2(){
		$upload = new \Think\Upload();
		$upload->maxSize   =     10*1000*1000;// 2m
			$upload->exts      =     array('jpg', 'gif', 'png', 'jpeg');// 设置附件上传类型
			$upload->rootPath  =     './Attached/'; // 设置附件上传根目录
			$save_folder = I('get.folder')!='' ? I('get.folder') : 'thumbs';
			$upload->savePath  =     $save_folder.'/'; // 设置附件上传（子）目录
		//上传文件
			$info   =   $upload->upload();
		if(!$info) {// 上传错误提示错误信息
			$tips = $upload->getError();
		}else{
			$tips = "OK";
		}
		$retArr = array(
			'img_url'=> $info['thumbs_hide2']['savepath'].$info['thumbs_hide2']['savename'],
			'up_msg'=> $tips,
			);
		echo(json_encode($retArr));
		//echo(json_encode($info));
	}
}