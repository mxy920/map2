<?php
namespace Back\Controller;
use Think\Controller;

class ShengjiController extends CommController {

	function yuncangFlow(){
		$where = '`id` > 0';
		if(I('get.uid')){
			$where .= ' and `uid` = '.I("get.uid");
		}

		if(I('get.prod_id')){
			$where .= ' and `prod_id` = '.I("get.prod_id");
		}

		$count =  M('Shengji_yun_flow')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Shengji_yun_flow')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();
		foreach($lists as $k=>$v){
			$lists[$k]['title'] = M('Xiangce')->where(['id'=>$v['prod_id']])->getField('title');
		}
		$this->lists = $lists;
		$this->display();
	}


	function yuncangV(){

		$lists = M('Shengji_prod')->where(['uid'=>I('get.uid'), 'fahuo_type'=>'yuncang'])->select();
		foreach($lists as $k=>$v){
			$lists[$k]['thumbs'] = M('Xiangce')->where(['id'=>$v['prod_id']])->getField('pic');
		}
		$this->lists = $lists;
		$this->display();
	}

	function yuncang(){
		$where = '`fahuo_type` = "yuncang"';

		if(I('get.username')){
			if($res = M('User')->where(['username'=>I('get.username')])->find()){
				$where .=' and `uid` ='.$res['id'];
			}else{
				$where .=' and `id`<0';
			}
			
		}


		$lists = M('Shengji_order')->where($where)->select();
		// print_r('<pre />');
		// print_r($lists);
		foreach($lists as $k=>$v){
			$lists[$k]['user']=M('User')->find($v['uid']);
		}
		$this->lists = $lists;
		$this->display();
	}

	function fahuoAll(){
		if(I('post.id')){
			foreach(I('post.id') as $k=>$v){
				M('Shengji_order')->where(['id'=>$v])->save(['send_no'=>'', 'is_send'=>1]);
			}
			die(json_encode(array('code'=>1)));
		}
	}
	
	public function _initialize(){
		parent::_initialize();
	}

	function finish(){
		if(I('get.id')){
			M('Shengji_order')->where(['id'=>I('get.id')])->save(['is_finish'=>1]);
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	function sendOrder(){
		if(I('get.id')){
			M('Shengji_order')->where(['id'=>I("get.id")])->save(['send_no'=>I("get.send_no"), 'is_send'=>1]);
			die(json_encode(['code'=>1]));
		}
	}

	function edit(){
		$this->order = $order = M('Shengji_order')->find(I('get.id'));
		$lists = M('Shengji_prod')->where(['order_no'=>$order['order_no']])->order('id desc')->select();
		foreach($lists as $k=>$v){
			$lists[$k]['thumbs'] = M('Xiangce')->where(['id'=>$v['prod_id']])->getField('pic');
		}
		// print_r($order);
		$this->lists = $lists;
		$this->total = $order['total'];

		$this->daili_text = M('Region_province')->where(['PROVINCE_CODE'=>$order['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$order['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$order['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$order['street']])->getField('short_name')
				.$order['sqfwzx_name'];
				
			if($order['address_id']>0){
				$address = M('Address')->find($order['address_id']);
				$this->address_text = $address['name'].$address['mobile'].'<br />'.
				M('Region_province')->where(['PROVINCE_CODE'=>$address['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$address['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$address['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$address['street']])->getField('short_name')
				.$address['address'];
			}

			if($order['ziti_id']>0){
				$ziti = M('Art')->find($order['ziti_id']);
				$this->ziti_text = M('Region_province')->where(['PROVINCE_CODE'=>$ziti['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$ziti['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$ziti['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$ziti['street']])->getField('short_name')
				.$ziti['address'].$ziti['title'];
			}

		$this->vip_type_text = C('MEMBER_TYPE')[$order['vip_type']];
		$this->user=M('User')->find($order['uid']);
		$this->display();
	}





	public function index(){
		$where = '`id`>0';

		$where.=' and `fahuo_type` <> "yuncang"';
		
		if(I('get.key')){
			$where .=' and `order_no` like "%'.I('get.key').'%"';
		}


		if(I('get.username')){
			if($res = M('User')->where(['username'=>I('get.username')])->find()){
				$where .=' and `uid` ='.$res['id'];
			}else{
				$where .=' and `id`<0';
			}
			
		}


		if(I('get.start_time')){
			$where .=' and `add_time` >='.strtotime(I('get.start_time'));
		}


		if(I('get.end_time')){
			$where .=' and `add_time` <='.(strtotime(I('get.end_time'))+24*3600);
		}
		// echo($where);

		$count =  M('Shengji_order')->where($where)->count();
		$page = new \Think\Page($count,10);
		$page->setConfig('theme', "%UP_PAGE% %LINK_PAGE% %DOWN_PAGE% %END% <label class='f_14 clr_6'>共%TOTAL_ROW%条</label>");
		$this->page = $page->show();
		$lists = M('Shengji_order')->where($where)->order('id desc')->limit($page->firstRow.','.$page->listRows)->select();

		foreach($lists as $k=>$v){
			$lists[$k]['user']= M('User')->find($v['uid']);
			$lists[$k]['daili_text'] = M('Region_province')->where(['PROVINCE_CODE'=>$v['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$v['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$v['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$v['street']])->getField('short_name')
				.$v['address'].$v['sqfwzx_name'];;
			if($v['address_id']>0){
				$address = M('Address')->find($v['address_id']);
				$lists[$k]['address_text'] = $address['name'].$address['mobile'].'<br />'.
				M('Region_province')->where(['PROVINCE_CODE'=>$address['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$address['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$address['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$address['street']])->getField('short_name')
				.$address['address'];
			}

			if($v['ziti_id']>0){
				$ziti = M('Art')->find($v['ziti_id']);
				$lists[$k]['ziti_text'] = M('Region_province')->where(['PROVINCE_CODE'=>$ziti['province']])->getField('short_name')
				. M('Region_city')->where(['CITY_CODE'=>$ziti['city']])->getField('short_name')
				. M('Region_area')->where(['AREA_CODE'=>$ziti['area']])->getField('short_name')
				. M('Region_street')->where(['STREET_CODE'=>$ziti['street']])->getField('short_name')
				.$ziti['address'].$ziti['title'];
			}

			$lists[$k]['vip_type_text'] = C('MEMBER_TYPE')[$v['vip_type']];
			
		}
		// print_r('<pre />');
		//print_r($lists);
		$this->lists =$lists;

		$this->display();
		
	}



	
	public function del(){
		$res = M('Shengji_order')->find(I('get.id'));
		
		//删除图片
		// if($res['thumbs']!=''){
		// 	@unlink(realpath('.').'/Attached/'.$res['thumbs']);	
		// }

		// M('Shengji_prod')->where(['order_no'=>$res['order_no']])->delete();
		
		M('Shengji_order')->where(['id'=>$res['id']])->save(['is_del'=>1]);
		die(json_encode(['code'=>1, 'msg'=>'操作成功']));
	}
}