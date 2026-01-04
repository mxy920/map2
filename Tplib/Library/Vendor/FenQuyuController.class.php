<?php
namespace Back\Controller;
use Think\Controller;
class FenQuyuController extends CommController {
	public function _initialize(){
		// parent::_initialize();
	}



	function fenrun($uid, $vip_type, $province, $city, $area, $feiyong){
		$new_vip_type = $vip_type;

		$cur_user = M('User')->find($uid);

		//会员加盟设置表信息
		$lists = M('Setting_jm')->order('id asc')->select();
		 $jm = [];
		 foreach($lists as $k=>$v){
		 	$jm[$k+1] = $v;
		 }
		 // print_r('<pre />');
		 // print_r($jm);

		$price = $feiyong;

		$jiangjin_qu = 0;
		$jiangjin_shi = 0;
		$jiangjin_sheng = 0;
		
		//先找区
		 if($qu = M('User')->where(['province'=>$province, 'city'=>$city ,'area'=>$area ,'vip_type'=>5])->find()){
		 	//对应区域业绩奖金
		 	$jiangjin_qu = $jm[5]['qyyj']/100 * $price;
			// print_r( M('User')->_sql());
		 	//继续找市 
		 	if($shi = M('User')->where(['province'=>$province, 'city'=>$city, 'vip_type'=>6])->find()){
		 		//被区截流
		 		$jiangjin_shi =  ($jm[6]['qyyj']-$jm[5]['qyyj'])/100*$price;
		 		//有市再找省
		 		 if($sheng = M('User')->where(['province'=>$province, 'vip_type'=>7])->find()){
		 		 	//被市截流
		 		 	$jiangjin_sheng =  ($jm[7]['qyyj']-$jm[6]['qyyj'])/100*$price;
		 		 }

		 	//没市代找省代
		 	}else  if($sheng = M('User')->where(['province'=>$province, 'vip_type'=>7])->find()){
		 		$jiangjin_sheng =   $jm[7]['qyyj']/100 * $price;
		 	}


		 //没区找市
		 }else if($shi = M('User')->where(['province'=>$province, 'city'=>$city, 'vip_type'=>6])->find()){
		 	//对应区域业绩奖金，直接分比例，没有被区截流
		 	$jiangjin_shi = $jm[6]['qyyj']/100 * $price;

		 	//继续找省
		 	 if($sheng = M('User')->where(['province'=>$province, 'vip_type'=>7])->find()){
		 	 	//被市截流
				$jiangjin_sheng =  ($jm[7]['qyyj']-$jm[6]['qyyj'])/100*$price;
		 	 }


		  //没市找省
		 }else if($sheng = M('User')->where(['province'=>$province, 'vip_type'=>7])->find()){
		 	//对应区域业绩奖金
		 	$jiangjin_sheng = $jm[7]['qyyj']/100 * $price;
		 }


		 // print_r('jiangjin_qu>>>>'.$jiangjin_qu.'<br />');
		 // print_r('jiangjin_shi>>>>'.$jiangjin_shi.'<br />');
		 // print_r('jiangjin_sheng>>>>'.$jiangjin_sheng.'<br />');

		 if($jiangjin_qu>0){
		 	$user_xx = M('User')->where(['province'=>$province, 'city'=>$city ,'area'=>$area ,'vip_type'=>5])->find();

		 	M('User')->where(['id'=>$user_xx['id']])->setInc('balance', $jiangjin_qu);

		 	 M('Bonus_flow') ->add([
				'amount'=>$jiangjin_qu,
				'add_time'=>time(),
				'uid'=>$user_xx['id'],
				'desc'=>'区域业绩，区代，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
				'amount_type'=>'+',
				'buy_type'=>'后台会员购买',
				'pay_type'=>'后台会员设定',
			]);
		 }

		 if($jiangjin_shi>0){
		 	$user_xx = M('User')->where(['province'=>$province, 'city'=>$city, 'vip_type'=>6])->find();
		 	
		 	M('User')->where(['id'=>$user_xx['id']])->setInc('balance', $jiangjin_shi);

		 	 M('Bonus_flow') ->add([
				'amount'=>$jiangjin_shi,
				'add_time'=>time(),
				'uid'=>$user_xx['id'],
				'desc'=>'区域业绩，市代，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
				'amount_type'=>'+',
				'buy_type'=>'后台会员购买',
				'pay_type'=>'后台会员设定',
			]);
		 }

		  if($jiangjin_sheng>0){
		 	$user_xx = M('User')->where(['province'=>$province, 'vip_type'=>7])->find();
		 	
		 	M('User')->where(['id'=>$user_xx['id']])->setInc('balance', $jiangjin_sheng);

		 	 M('Bonus_flow') ->add([
				'amount'=>$jiangjin_sheng,
				'add_time'=>time(),
				'uid'=>$user_xx['id'],
				'desc'=>'区域业绩，省代，来自'.$cur_user['username'].'(id:'.$cur_user['id'].')',
				'amount_type'=>'+',
				'buy_type'=>'后台会员购买',
				'pay_type'=>'后台会员设定',
			]);
		 }
	

	}



	function getParents($arr){
		$temp = [];
		foreach($arr as $k=>$v){
			$temp[] = $v;
			$child = M('User')->where(['my_invite_code'=>$v['from_invite_code']])->order('id asc')->select();
			//合并数组以得到最终结果
			$temp = array_merge($temp,$this->getParents($child));
		}
		return $temp;
	}



}